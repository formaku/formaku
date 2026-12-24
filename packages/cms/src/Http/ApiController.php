<?php

namespace Formaku\Cms\Http;

use DateTimeInterface;
use Formaku\Cms\Models\Collection;
use Formaku\Cms\Models\Media;
use Formaku\Cms\Models\Record;
use Formaku\Cms\Models\Revision;
use Formaku\Cms\Services\CollectionAccess;
use Formaku\Cms\Services\FieldAccess;
use Formaku\Cms\Services\MediaUsage;
use Formaku\Cms\Services\MediaVariants;
use Formaku\Cms\Services\PortalAttachments;
use Formaku\Cms\Services\PortalFields;
use Formaku\Cms\Services\PublicPages;
use Formaku\Cms\Services\RecordService;
use Formaku\Cms\Services\PortalProjectGeneration;
use Formaku\Cms\Services\Registry;
use Formaku\Cms\Services\Renderer;
use Formaku\Cms\Services\RevisionChanges;
use Formaku\Cms\Services\RuntimeObservation;
use Formaku\Cms\Services\SchemaValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiController
{
    public function __construct(private FieldAccess $fieldAccess) {}

    public function bootstrap(Request $r): array
    {
        $registry = app(Registry::class);
        $bootstrap = ['staff' => is_callable(config('formaku.staff')) ? (config('formaku.staff'))() : [], 'abilities' => collect(['work', 'build', 'publish'])->mapWithKeys(fn ($ability) => [$ability => (config('formaku.authorize'))($r->user(), $ability)])->all(), 'user' => ['name' => $r->user()->name, 'id' => $r->user()->id], 'collections' => $this->collections($r), 'counts' => ['records' => $this->visibleCount($r->user()), 'published' => $this->visibleCount($r->user(), true), 'media' => Media::count()], 'providers' => collect(config('formaku.ai'))->map(fn ($p) => ['configured' => ! empty($p['key']) && ! empty($p['model']), 'model' => $p['model']]), 'blocks' => array_keys($registry->builtInBlocks()), 'extensions' => $registry->panelExtensions($r->user())];

        $bootstrap['fieldTypes'] = $registry->fieldTypes();
        $bootstrap['blockTypes'] = $registry->blockTypes();

        if ($bootstrap['abilities']['build']) {
            $portalGeneration = app(PortalProjectGeneration::class);
            $bootstrap['providers'] = $bootstrap['providers']->map(fn ($provider, $key) => $provider + ['portal_configured' => $portalGeneration->configurationError($key) === null]);
            $bootstrap['roles'] = $this->roleCatalog();
            $runtimeWorkflowUrl = RuntimeObservation::workflowUrl(config('formaku.github.repository'));
            if ($runtimeWorkflowUrl !== null) {
                $bootstrap['runtimeWorkflowUrl'] = $runtimeWorkflowUrl;
            }
        }

        return $bootstrap;
    }

    /** @return list<array{key: string, label: string}> */
    private function roleCatalog(): array
    {
        $configured = config('formaku.roles');
        if (! is_array($configured)) {
            return [];
        }

        $roles = [];
        foreach ($configured as $key => $label) {
            $key = (string) $key;
            if ($key === '' || trim($key) !== $key || ! is_string($label) || trim($label) === '') {
                continue;
            }

            $roles[] = ['key' => $key, 'label' => trim($label)];
        }

        return $roles;
    }

    public function collections(Request $request)
    {
        return $this->visibleCollections($request->user())
            ->map(fn (Collection $collection) => $this->collectionDocument($collection, $request->user()));
    }

    public function schema(Request $r, SchemaValidator $v)
    {
        $id = $r->input('id');

        return DB::transaction(function () use ($r, $v, $id) {
            $c = $id ? Collection::lockForUpdate()->findOrFail($id) : null;
            if ($c) {
                abort_unless((int) $r->input('version') === $c->version, 409);
            }$data = $v->validate($r->all(), $c?->definition);
            if ($c) {
                abort_unless($data['key'] === $c->key && $data['kind'] === $c->kind, 422);
            }$data['version'] = $c ? $c->version + 1 : 1;
            $c ? $c->update($data) : $c = Collection::create($data);
            DB::table('formaku_schema_versions')->insert(['collection_id' => $c->id, 'version' => $c->version, 'definition' => json_encode($c->definition), 'created_at' => now(), 'updated_at' => now()]);

            return $c;
        });
    }

    public function records(Request $r, Collection $collection): LengthAwarePaginator
    {
        $user = $r->user();
        $hidden = $this->hiddenFields($collection, $user);
        $query = app(CollectionAccess::class)->query($collection, $user)->with('draft:id,record_id,data');
        $filters = [];

        if ($r->query->has('publication')) {
            $publication = $r->query('publication');
            if (! in_array($publication, ['unpublished', 'published', 'changed'], true)) {
                throw ValidationException::withMessages(['publication' => 'The publication filter must be unpublished, published or changed.']);
            }
            if ($collection->kind !== 'content') {
                throw ValidationException::withMessages(['publication' => 'The publication filter is available only for content collections.']);
            }

            match ($publication) {
                'unpublished' => $query->whereNull('published_id'),
                'published' => $query->whereNotNull('published_id'),
                'changed' => $query->whereNotNull('published_id')->whereNotNull('draft_id')->whereColumn('draft_id', '<>', 'published_id'),
            };
            $filters['publication'] = $publication;
        }

        $scheduled = $r->query('scheduled');
        if ($r->query->has('scheduled') && ! in_array($scheduled, ['0', '1'], true)) {
            throw ValidationException::withMessages(['scheduled' => 'The scheduled filter must be 0 or 1.']);
        }
        if ($scheduled === '1') {
            if ($collection->kind !== 'content') {
                throw ValidationException::withMessages(['scheduled' => 'The scheduled filter is available only for content collections.']);
            }

            $query->whereNotNull('publish_at')->orderBy('publish_at');
            $filters['scheduled'] = $scheduled;
        }
        if ($r->filled('state')) {
            $filters['state'] = (string) $r->string('state');
            $query->where('state', $filters['state']);
        }
        if ($r->filled('search')) {
            $filters['search'] = (string) $r->string('search');
            if ($this->titleIsHidden($hidden)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('published_title', 'like', '%'.$filters['search'].'%');
            }
        }
        $label = $this->labelFilter($r);
        if ($label !== '') {
            $fields = array_keys($this->fieldAccess->readableData($collection, ['title' => null, 'name' => null], $user));
            $this->filterDraftLabel($query, $fields, $label);
            $filters['label'] = $label;
        }
        if ($this->titleIsHidden($hidden)) {
            $query->with('published:id,record_id,data');
        }

        return $query->orderByDesc('id')->paginate(25)->appends($filters)->through(
            fn (Record $record) => $this->document($record, $collection, $user, $hidden),
        );
    }

    /**
     * Counts per visible collection and the records changed last, for the start screen of the panel.
     *
     * @return array{collections: list<array<string, mixed>>, recent: list<array<string, mixed>>}
     */
    public function overview(Request $request): array
    {
        $user = $request->user();
        $collections = $this->visibleCollections($user)->keyBy('id');
        $records = fn (): Builder => app(CollectionAccess::class)->queryAcrossCollections($collections, $user);

        $totals = $records()->toBase()->select('collection_id')->selectRaw('count(*) as total')
            ->selectRaw('sum(case when published_id is null then 1 else 0 end) as unpublished')
            ->selectRaw('sum(case when published_id is not null and draft_id <> published_id then 1 else 0 end) as changed')
            ->selectRaw('sum(case when publish_at is not null then 1 else 0 end) as scheduled')
            ->groupBy('collection_id')->get()->keyBy('collection_id');
        $states = $records()->toBase()->select('collection_id', 'state')->selectRaw('count(*) as total')
            ->groupBy('collection_id', 'state')->get()->groupBy('collection_id');

        return [
            'collections' => $collections->map(fn (Collection $collection) => [
                'id' => $collection->id,
                'total' => (int) ($totals[$collection->id]->total ?? 0),
                'states' => (object) collect($states[$collection->id] ?? [])
                    ->mapWithKeys(fn (object $row) => [$row->state => (int) $row->total])->all(),
            ] + ($collection->kind === 'content' ? [
                'unpublished' => (int) ($totals[$collection->id]->unpublished ?? 0),
                'changed' => (int) ($totals[$collection->id]->changed ?? 0),
                'scheduled' => (int) ($totals[$collection->id]->scheduled ?? 0),
            ] : []))->values()->all(),
            'recent' => $records()->with('draft:id,record_id,data')->latest('updated_at')->orderByDesc('id')->limit(8)->get()
                ->map(fn (Record $record) => $this->recordSummary($record, $collections[$record->collection_id], $user))->all(),
        ];
    }

    /**
     * Records from every visible collection whose title or name contains the text.
     *
     * @return list<array<string, mixed>>
     */
    public function find(Request $request): array
    {
        $label = $this->labelFilter($request);
        if ($label === '') {
            return [];
        }

        $user = $request->user();
        $found = [];
        foreach ($this->visibleCollections($user) as $collection) {
            $query = app(CollectionAccess::class)->query($collection, $user)->with('draft:id,record_id,data');
            $fields = array_keys($this->fieldAccess->readableData($collection, ['title' => null, 'name' => null], $user));
            $this->filterDraftLabel($query, $fields, $label);
            foreach ($query->orderByDesc('id')->limit(5)->get() as $record) {
                $found[] = $this->recordSummary($record, $collection, $user);
            }
            if (count($found) >= 20) {
                break;
            }
        }

        return array_slice($found, 0, 20);
    }

    /** @return array<string, mixed> */
    private function recordSummary(Record $record, Collection $collection, object $user): array
    {
        $data = $this->fieldAccess->readableData($collection, $this->revisionData($record, $record->draft), $user);
        $label = collect([$data['title'] ?? null, $data['name'] ?? null])
            ->first(fn (mixed $value): bool => is_string($value) && trim($value) !== '');

        return [
            'id' => $record->id,
            'collection_id' => $collection->id,
            'label' => $label ?? '#'.$record->id,
            'state' => $record->state,
            'published_id' => $record->published_id,
            'draft_id' => $record->draft_id,
            'publish_at' => $record->publish_at,
            'updated_at' => $record->updated_at,
        ];
    }

    private function labelFilter(Request $request): string
    {
        $label = $request->query('label', '');
        if (is_string($label)) {
            $label = trim($label, " \t\n\r\v\f");
        }
        if (! is_string($label) || ! mb_check_encoding($label, 'UTF-8') || str_contains($label, "\0") || mb_strlen($label, 'UTF-8') > 200) {
            throw ValidationException::withMessages(['label' => 'The label filter must be text of up to 200 characters.']);
        }

        return $label;
    }

    /** @param list<string> $fields */
    private function filterDraftLabel(Builder $query, array $fields, string $label): void
    {
        if ($fields === []) {
            $query->whereRaw('1 = 0');

            return;
        }

        $pattern = '%'.strtr($label, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
        $query->whereHas('draft', function (Builder $draft) use ($fields, $pattern): void {
            $draft->whereColumn('formaku_revisions.record_id', 'formaku_records.id');
            $draft->where(function (Builder $matches) use ($fields, $pattern): void {
                $connection = $matches->getQuery()->getConnection();
                $grammar = $connection->getQueryGrammar();
                $data = $grammar->wrap('formaku_revisions.data');
                foreach ($fields as $field) {
                    $selector = $grammar->wrap('formaku_revisions.data->'.$field);
                    $isText = match ($connection->getDriverName()) {
                        'sqlite' => "json_type({$data}, '$.{$field}') = 'text'",
                        'pgsql' => "json_typeof({$data}->'{$field}') = 'string'",
                        'mysql', 'mariadb' => "json_type(json_extract({$data}, '$.{$field}')) = 'STRING'",
                        default => '1 = 1',
                    };
                    $matches->orWhereRaw("({$isText} AND {$selector} LIKE ? ESCAPE '!')", [$pattern]);
                }
            });
        });
    }

    public function show(Request $request, Record $record): array
    {
        $includeHistory = $request->query('history');
        if ($request->query->has('history') && ! in_array($includeHistory, ['0', '1'], true)) {
            throw ValidationException::withMessages(['history' => 'The history option must be 0 or 1.']);
        }

        $collection = Collection::findOrFail($record->collection_id);
        $user = $request->user();
        $document = $this->document($record, $collection, $user, $this->hiddenFields($collection, $user));
        if ($includeHistory === '0') {
            return $document;
        }

        $history = Revision::where('record_id', $record->id)->latest('id')->get();
        if ($this->fieldAccess->hasRules($collection)) {
            $history = $history->map(fn (Revision $revision) => array_replace($revision->toArray(), [
                'data' => $this->fieldAccess->readableData($collection, $revision->data, $user),
            ]));
        }

        return $document + ['history' => $history];
    }

    public function revisions(Record $record): LengthAwarePaginator
    {
        return Revision::where('record_id', $record->id)->latest('id')->paginate(25, ['id', 'created_at']);
    }

    public function revisionComparison(Request $request, Record $record, string $revision): JsonResponse
    {
        $revisionId = filter_var($revision, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_unless($revisionId !== false && $record->draft_id !== null, 404);
        $revisions = Revision::where('record_id', $record->id)
            ->whereKey([$revisionId, $record->draft_id])
            ->get(['id', 'created_at', 'data'])->keyBy('id');
        $previous = $revisions->get($revisionId);
        $draft = $revisions->get($record->draft_id);
        abort_unless($previous && $draft, 404);

        $collection = Collection::findOrFail($record->collection_id);
        $user = $request->user();
        $before = $this->fieldAccess->readableData(
            $collection, RevisionChanges::data($previous), $user,
        );
        $after = $this->fieldAccess->readableData(
            $collection, RevisionChanges::data($draft), $user,
        );

        return response()->json([
            'revision' => ['id' => $previous->id, 'created_at' => $previous->created_at],
            'draft' => ['id' => $draft->id, 'created_at' => $draft->created_at],
            'changes' => RevisionChanges::between($collection->definition['fields'] ?? [], $before, $after),
        ])->header('Cache-Control', 'no-store');
    }

    /** @return list<array{id: int, name: string, size: int, url: string}> */
    public function attachmentIndex(
        Request $request,
        Record $record,
        CollectionAccess $collections,
        PortalAttachments $attachments,
    ): array {
        $this->checkAttachmentAccess($request, $record, $collections);

        return $attachments->metadata($record, 'formaku.staff.attachment');
    }

    public function attachment(
        Request $request,
        Record $record,
        string $attachment,
        CollectionAccess $collections,
        PortalAttachments $attachments,
    ): StreamedResponse {
        $this->checkAttachmentAccess($request, $record, $collections);

        return $attachments->download($record, $attachment);
    }

    private function checkAttachmentAccess(Request $request, Record $record, CollectionAccess $collections): void
    {
        $collection = Collection::findOrFail($record->collection_id);
        abort_unless(PortalFields::supportsCollection($collection->key, $collection->kind), 404);
        $collections->check($collection, $request->user(), false, $record);
    }

    public function relationOptions(Request $request, Collection $collection): array
    {
        $filters = $request->validate([
            'selected' => 'sometimes|array|max:100',
            'selected.*' => 'required|integer|min:1',
        ]);
        $labelFields = collect($collection->definition['fields'])
            ->filter(fn (array $field) => ! ($field['private'] ?? false)
                && $this->fieldAccess->canRead($collection, $field, $request->user()))
            ->pluck('key')->all();
        $labelKeys = array_intersect(['title', 'name'], $labelFields);
        $query = app(CollectionAccess::class)->query($collection, $request->user())
            ->select('id', 'draft_id')->with('draft:id,data')->orderByDesc('id');
        $option = static function (Record $record) use ($labelKeys): array {
            $data = $record->draft?->data ?? [];
            foreach ($labelKeys as $key) {
                if (is_string($data[$key] ?? null) && trim($data[$key]) !== '') {
                    return ['id' => $record->id, 'label' => $data[$key]];
                }
            }

            return ['id' => $record->id, 'label' => '#'.$record->id];
        };
        $selected = empty($filters['selected'])
            ? []
            : (clone $query)->whereKey($filters['selected'])->get()->map($option)->all();

        return $query->paginate(25)->appends($filters)->through($option)->toArray()
            + ['selected' => $selected];
    }

    public function save(Request $r, Collection $collection, RecordService $s): array
    {
        $dataRule = $this->fieldAccess->hasRules($collection) ? 'present|array' : 'required|array';
        $d = $r->validate(['id' => 'nullable|integer', 'version' => 'required|integer|min:0', 'data' => $dataRule]);
        $record = isset($d['id']) ? Record::where('collection_id', $collection->id)->findOrFail($d['id']) : null;
        $user = $r->user();
        $saved = $s->save($collection, $record, $d['data'], $d['version'], $user->id, actorUser: $user);
        $collection = Collection::findOrFail($saved->collection_id);

        return $this->document($saved, $collection, $user, $this->hiddenFields($collection, $user));
    }

    public function publish(Request $r, Record $record, RecordService $s): array
    {
        $d = $r->validate(['version' => 'required|integer']);

        try {
            $published = $s->publish($record, $d['version'], $r->user()->id);
        } catch (ValidationException|HttpExceptionInterface $error) {
            if ($error instanceof ValidationException || $error->getStatusCode() === 422) {
                $collection = Collection::findOrFail($record->collection_id);
                abort_if($this->hiddenFields($collection, $r->user()) !== [], 422, 'The draft could not be published.');
            }
            throw $error;
        }

        return $this->mutationDocument($published, $r->user());
    }

    public function unpublish(Request $r, Record $record, RecordService $s): array
    {
        $data = $r->validate(['version' => 'required|integer']);
        $updated = $s->unpublish($record, $data['version'], $r->user()->id);

        return $this->mutationDocument($updated, $r->user());
    }

    public function transition(Request $r, Record $record, RecordService $s): array
    {
        $d = $r->validate(['version' => 'required|integer', 'state' => 'required|string', 'assignee_id' => 'nullable|integer']);
        $updated = $s->transition($record, $d['version'], $d['state'], $r->user()->id, $d['assignee_id'] ?? null);

        return $this->mutationDocument($updated, $r->user());
    }

    public function schedule(Request $r, Record $record): array
    {
        $data = $r->validate(['version' => 'required|integer', 'publish_at' => 'required|date|after:now']);
        $timezone = config('app.timezone');
        $publishAt = Date::parse($data['publish_at'], $timezone)->setTimezone($timezone);
        $updated = $this->updateSchedule($record, $data['version'], $publishAt);

        return $this->mutationDocument($updated, $r->user());
    }

    public function cancelSchedule(Request $r, Record $record): array
    {
        $data = $r->validate(['version' => 'required|integer']);
        $updated = $this->updateSchedule($record, $data['version'], null);

        return $this->mutationDocument($updated, $r->user());
    }

    private function updateSchedule(Record $record, int $version, ?DateTimeInterface $publishAt): Record
    {
        return DB::transaction(function () use ($record, $version, $publishAt): Record {
            $record = Record::lockForUpdate()->findOrFail($record->id);
            abort_unless((int) $record->version === $version, 409);
            abort_unless(Collection::findOrFail($record->collection_id)->kind === 'content', 422);
            if ($publishAt !== null || $record->publish_at !== null) {
                $record->update(['publish_at' => $publishAt, 'version' => $record->version + 1]);
            }

            return $record;
        });
    }

    public function restore(Request $r, Record $record, Revision $revision, RecordService $s): array
    {
        abort_unless($revision->record_id === $record->id, 404);
        $collection = Collection::findOrFail($record->collection_id);
        $version = (int) $r->validate(['version' => 'required|integer'])['version'];
        $user = $r->user();
        $restored = $s->save($collection, $record, $revision->data, $version, $user->id, actorUser: $user, restore: true);

        $collection = Collection::findOrFail($restored->collection_id);

        return $this->document($restored, $collection, $user, $this->hiddenFields($collection, $user));
    }

    public function preview(Request $request, Record $record, Renderer $renderer): Response
    {
        $collection = Collection::findOrFail($record->collection_id);
        $draft = Revision::where('record_id', $record->id)->findOrFail($record->draft_id)->data;
        $data = $this->fieldAccess->readableData($collection, $draft, $request->user());

        return $this->renderPreview($record, $collection, $data, $renderer);
    }

    public function revisionPreview(Request $request, Record $record, string $revision, Renderer $renderer): Response
    {
        $collection = Collection::findOrFail($record->collection_id);
        $revisionId = filter_var($revision, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_unless($collection->kind === 'content' && $revisionId !== false, 404);
        $historical = Revision::where('record_id', $record->id)->findOrFail($revisionId)->data;
        $keys = array_flip(array_column($collection->definition['fields'] ?? [], 'key'));
        $data = $this->fieldAccess->readableData($collection, array_intersect_key($historical, $keys), $request->user());

        return $this->renderPreview($record, $collection, $data, $renderer);
    }

    private function renderPreview(Record $record, Collection $collection, array $data, Renderer $renderer): Response
    {
        $slug = is_string($data['slug'] ?? null) ? $data['slug'] : 'page-'.$record->id;
        $title = $data['title'] ?? $data['name'] ?? $slug;

        return response()->view('formaku::page', $renderer->page($collection->definition, $data, is_string($title) ? $title : $slug, $slug))
            ->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex');
    }

    public function media(Request $request)
    {
        $filters = $request->validate(['kind' => 'sometimes|in:public-image']);
        $query = Media::latest()->orderByDesc('id');
        if (isset($filters['kind'])) {
            $query->where('visibility', 'public')->where('mime', 'like', 'image/%');
        }

        return $query->paginate(30)->appends($filters);
    }

    public function mediaUsage(Request $request, string $mediaId, MediaUsage $usage): LengthAwarePaginator
    {
        $id = filter_var($mediaId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_if($id === false, 404);
        $media = Media::findOrFail($id);

        return $usage->records($media->id, $request->user());
    }

    public function upload(Request $r, MediaVariants $variants): Media
    {
        $d = $r->validate(['file' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,pdf', 'visibility' => 'required|in:public,private', 'alt' => 'nullable|string|max:250']);
        $f = $r->file('file');
        $disk = $d['visibility'] === 'public' ? 'public' : 'local';
        $path = $f->store('formaku', $disk);

        $media = Media::create(['owner_id' => $r->user()->id, 'disk' => $disk, 'path' => $path, 'name' => $f->getClientOriginalName(), 'mime' => $f->getMimeType(), 'visibility' => $d['visibility'], 'alt' => $d['alt'] ?? '', 'size' => $f->getSize()]);
        try {
            $variants->generate($media);
        } catch (Throwable $error) {
            report($error);
        }

        return $media;
    }

    public function updateMedia(Request $request, string $mediaId): Media
    {
        $id = filter_var($mediaId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_if($id === false, 404);
        $media = Media::findOrFail($id);
        if ($media->visibility === 'public') {
            $authorize = config('formaku.authorize');
            abort_unless(is_callable($authorize) && $authorize($request->user(), 'publish'), 403);
        }

        $metadata = $request->validate([
            'name' => ['required', 'string', 'max:255', 'not_regex:~[/\\\\[:cntrl:]]~'],
            'alt' => 'present|nullable|string|max:250',
        ]);

        $media->update([
            'name' => $metadata['name'],
            'alt' => $metadata['alt'] ?? '',
        ]);

        return $media;
    }

    public function export(Request $r)
    {
        return ['format' => 'formaku.project', 'version' => 1, 'collections' => $this->visibleCollections($r->user())->map(fn ($c) => $c->only('key', 'name', 'kind', 'definition'))->values()];
    }

    public function import(Request $r, SchemaValidator $v)
    {
        $d = $r->validate(['format' => 'required|in:formaku.project', 'version' => 'required|in:1', 'collections' => 'required|array|max:50']);
        $collections = [];
        foreach ($d['collections'] as $c) {
            $validated = $v->validate($c);
            abort_if(Collection::where('key', $validated['key'])->exists(), 409, 'Collection already exists');
            $collections[] = $validated;
        }

        return DB::transaction(function () use ($collections) {
            foreach ($collections as $c) {
                $c = Collection::create($c);
                DB::table('formaku_schema_versions')->insert(['collection_id' => $c->id, 'version' => 1, 'definition' => json_encode($c->definition), 'created_at' => now(), 'updated_at' => now()]);
            }

            return ['imported' => count($collections)];
        });
    }

    private function visibleCollections(object $user)
    {
        $policy = app(CollectionAccess::class);

        return Collection::all()->filter(fn ($collection) => $policy->rule($collection, $user)['scope'] !== 'none')->values();
    }

    private function visibleCount(object $user, bool $published = false): int
    {
        $policy = app(CollectionAccess::class);

        return $this->visibleCollections($user)->sum(function ($collection) use ($policy, $user, $published) {
            $query = $policy->query($collection, $user);

            return ($published ? $query->whereNotNull('published_id') : $query)->count();
        });
    }

    private function collectionDocument(Collection $collection, object $user): array
    {
        $document = $collection->toArray();
        $document['can_create'] = app(CollectionAccess::class)->canCreate($collection, $user);
        if (! $this->fieldAccess->hasRules($collection) || (config('formaku.authorize'))($user, 'build')) {
            return $document;
        }

        $fields = [];
        foreach ($collection->definition['fields'] as $field) {
            $readable = $this->fieldAccess->canRead($collection, $field, $user);
            $writable = $readable && $this->fieldAccess->canWrite($collection, $field, $user);
            if (! $writable && ($field['required'] ?? false)) {
                $document['can_create'] = false;
            }
            if (! $readable) {
                continue;
            }
            if (! $writable) {
                $field['writable'] = false;
            }
            unset($field['access']);
            $fields[] = $field;
        }
        $document['definition']['fields'] = $fields;

        return $document;
    }

    /** @return list<string> */
    private function hiddenFields(Collection $collection, object $user): array
    {
        if (! $this->fieldAccess->hasRules($collection)) {
            return [];
        }

        return collect($collection->definition['fields'])
            ->reject(fn (array $field) => $this->fieldAccess->canRead($collection, $field, $user))
            ->pluck('key')->all();
    }

    private function titleIsHidden(array $hidden): bool
    {
        return array_intersect(['title', 'name', 'slug'], $hidden) !== [];
    }

    private function mutationDocument(Record $record, object $user): array
    {
        $collection = Collection::findOrFail($record->collection_id);

        return $this->recordAttributes($record, $collection, $user, $this->hiddenFields($collection, $user));
    }

    private function recordAttributes(Record $record, Collection $collection, object $user, array $hidden): array
    {
        $document = $record->attributesToArray();
        if ($hidden !== []) {
            unset($document['search_text']);
        }
        $fallback = $record->published_slug ?? '#'.$record->id;
        if (in_array('slug', $hidden, true)) {
            unset($document['published_slug']);
            $fallback = '#'.$record->id;
        }
        if ($this->titleIsHidden($hidden)) {
            $document['published_title'] = null;
            if ($record->published_id !== null) {
                $record->loadMissing('published:id,record_id,data');
                $data = $this->fieldAccess->readableData($collection, $this->revisionData($record, $record->published), $user);
                $document['published_title'] = PublicPages::title($data, $fallback);
            }
        }

        return $document;
    }

    private function document(Record $record, Collection $collection, object $user, array $hidden): array
    {
        $record->loadMissing('draft:id,record_id,data');
        $data = $this->revisionData($record, $record->draft);

        return $this->recordAttributes($record, $collection, $user, $hidden)
            + ['data' => $this->fieldAccess->readableData($collection, $data, $user)];
    }

    private function revisionData(Record $record, ?Revision $revision): array
    {
        return $revision && (int) $revision->record_id === (int) $record->id ? $revision->data : [];
    }
}

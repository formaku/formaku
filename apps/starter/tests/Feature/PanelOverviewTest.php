<?php

namespace Tests\Feature;

use App\Models\User;
use Formaku\Cms\Models\Collection;
use Formaku\Cms\Models\Record;
use Formaku\Cms\Models\Revision;
use Formaku\Cms\Services\RecordService;
use Formaku\Cms\Services\StateLabels;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PanelOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_overview_counts_drafts_schedules_and_states_and_lists_recent_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pages = $this->collection('pages', 'content', [$this->field('title')]);
        $requests = $this->collection('requests', 'data', [$this->field('name')]);
        $records = app(RecordService::class);

        $page = $records->save($pages, null, ['title' => 'Published page'], 0, $admin->id);
        $page = $records->publish($page, $page->version, $admin->id);
        $page = $records->save($pages, $page, ['title' => 'Edited page'], $page->version, $admin->id);
        $this->record($pages, $admin, ['title' => 'Scheduled page'], ['publish_at' => '2027-01-04 09:00:00']);
        $this->record($requests, $admin, ['name' => 'First request'], ['state' => 'new']);
        $latest = $this->record($requests, $admin, ['name' => 'Second request'], ['state' => 'closed']);
        Record::whereKey($latest->id)->update(['updated_at' => now()->addMinute()]);

        $overview = $this->actingAs($admin)->getJson('/formaku/api/v1/overview')->assertOk()->json();

        $counts = collect($overview['collections'])->keyBy('id');
        $this->assertSame(
            ['total' => 2, 'unpublished' => 1, 'changed' => 1, 'scheduled' => 1],
            array_intersect_key($counts[$pages->id], array_flip(['total', 'unpublished', 'changed', 'scheduled'])),
        );
        $this->assertEqualsCanonicalizing(['new' => 1, 'closed' => 1], $counts[$requests->id]['states']);
        $this->assertArrayNotHasKey('unpublished', $counts[$requests->id]);
        $this->assertCount(4, $overview['recent']);
        $this->assertSame([$latest->id, 'Second request'], [$overview['recent'][0]['id'], $overview['recent'][0]['label']]);
        $this->assertContains('Edited page', array_column($overview['recent'], 'label'));
    }

    public function test_overview_and_search_stay_within_collection_scope_and_field_permissions(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $other = User::factory()->create(['role' => 'editor']);
        $own = $this->collection('own', 'data', [$this->field('title')], ['editor' => ['scope' => 'own', 'write' => true]]);
        $secret = $this->collection('secret', 'data', [$this->field('title', ['publisher'])]);
        $hidden = $this->collection('hidden', 'data', [$this->field('title')], ['publisher' => ['scope' => 'all', 'write' => true]]);
        $mine = $this->record($own, $editor, ['title' => 'Matching mine']);
        $this->record($own, $other, ['title' => 'Matching other owner']);
        $private = $this->record($secret, $other, ['title' => 'Matching private title']);
        $this->record($hidden, $other, ['title' => 'Matching hidden collection']);

        $overview = $this->actingAs($editor)->getJson('/formaku/api/v1/overview')->assertOk()
            ->assertDontSee('other owner')->assertDontSee('private title')->assertDontSee('hidden collection')->json();
        $totals = array_column($overview['collections'], 'total', 'id');
        $this->assertSame(1, $totals[$own->id]);
        $this->assertArrayNotHasKey($hidden->id, $totals);
        $this->assertSame('#'.$private->id, collect($overview['recent'])->firstWhere('id', $private->id)['label']);

        $this->getJson('/formaku/api/v1/find?label=Matching')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.id', $mine->id)->assertJsonPath('0.collection_id', $own->id)->assertJsonPath('0.label', 'Matching mine');
        $this->getJson('/formaku/api/v1/find?label=%20')->assertOk()->assertExactJson([]);
        $this->getJson('/formaku/api/v1/find?label='.str_repeat('x', 201))->assertUnprocessable();
    }

    public function test_the_panel_api_rejects_customers_and_guests(): void
    {
        $this->getJson('/formaku/api/v1/overview')->assertUnauthorized();
        foreach (['client', 'customer'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->getJson('/formaku/api/v1/overview')->assertForbidden();
            $this->getJson('/formaku/api/v1/find?label=x')->assertForbidden();
        }
    }

    public function test_sign_in_opens_the_panel_for_staff_and_the_portal_for_customers(): void
    {
        foreach (['admin' => '/formaku', 'editor' => '/formaku', 'client' => '/portal', 'customer' => '/portal'] as $role => $target) {
            $user = User::factory()->create(['role' => $role, 'password' => Hash::make('synthetic-password')]);
            $this->post('/login', ['email' => $user->email, 'password' => 'synthetic-password'])->assertRedirect($target);
            $this->post('/logout')->assertRedirect('/');
            $this->assertGuest();
        }
    }

    public function test_the_panel_offers_sign_out_and_the_portal_names_the_states(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/formaku')->assertOk()->assertSee('<meta name="formaku-logout" content="/logout">', false);

        $customer = User::factory()->create(['role' => 'customer', 'email_verified_at' => now()]);
        $requests = $this->collection('requests', 'data', [$this->field('title')]);
        $requests->update(['definition' => $requests->definition + ['states' => ['new', 'in_progress', 'closed']]]);
        $record = $this->record($requests, $customer, ['title' => 'Wycena'], ['state' => 'in_progress']);
        $this->actingAs($customer)->get('/portal')->assertOk()->assertSee('W toku')->assertSee('action="/logout"', false)
            ->assertSee('value="in_progress"', false);
        $this->get('/portal/requests/'.$record->id)->assertOk()->assertSee('W toku');
    }

    public function test_state_labels_keep_names_written_by_the_author(): void
    {
        $this->assertSame('Nowe', StateLabels::label('new'));
        $this->assertSame('Ready for pickup', StateLabels::label('ready_for_pickup'));
        $this->assertSame('Do odbioru', StateLabels::label('Do odbioru'));
        $this->assertSame([1, 2, 3, 1], array_map(
            fn (string $state): int => StateLabels::step($state, ['new', 'in_progress', 'closed']),
            ['new', 'in_progress', 'closed', 'unknown'],
        ));
    }

    private function field(string $key, ?array $readRoles = null): array
    {
        return ['key' => $key, 'label' => ucfirst($key), 'type' => 'text']
            + ($readRoles === null ? [] : ['private' => true, 'access' => ['read' => $readRoles]]);
    }

    private function collection(string $key, string $kind, array $fields, ?array $access = null): Collection
    {
        return Collection::create([
            'key' => $key, 'name' => ucfirst($key), 'kind' => $kind, 'definition' => ['fields' => $fields, 'access' => $access],
        ]);
    }

    private function record(Collection $collection, User $owner, array $data, array $attributes = []): Record
    {
        $record = Record::create($attributes + ['collection_id' => $collection->id, 'owner_id' => $owner->id]);
        $draft = Revision::create(['record_id' => $record->id, 'schema_version' => $collection->version, 'data' => $data]);
        $record->update(['draft_id' => $draft->id]);

        return $record;
    }
}

@extends('formaku::layout', ['title' => isset($previewFormUrl) ? 'Podgląd formularza zapytania' : 'Moje zgłoszenia'])

@section('content')
    @php
        $filtered = ($portalRequestId ?? '') !== '' || ($portalState ?? '') !== '' || ($portalRequestIdInvalid ?? false);
    @endphp
    <div class="portal">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-semibold tracking-tight">{{ isset($previewFormUrl) ? 'Podgląd formularza zapytania' : 'Moje zgłoszenia' }}</h1>
        @unless (isset($previewFormUrl))
            <div class="flex flex-wrap gap-2">
                <a href="#portal-new-request" class="btn btn-primary lg:hidden">Nowe zgłoszenie</a>
                @include('formaku::logout')
            </div>
        @endunless
    </div>
    @if ($previewValidated ?? false)
        <p role="status" class="text-success mb-4">Próbne dane przeszły walidację.</p>
    @endif
    @if (session('status'))
        <p role="status" class="text-success mb-4">{{ session('status') }}</p>
    @endif
    <div @class(['grid items-start gap-6', 'lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]' => !isset($previewFormUrl)])>
        @unless (isset($previewFormUrl))
        <section class="panel-card overflow-hidden" aria-labelledby="portal-history-heading">
            <h2 id="portal-history-heading" class="panel-card-title">Historia zgłoszeń</h2>
            @if ($filtered || $records->total() > 0)
            <form method="get" action="{{ url('/portal') }}" aria-label="Filtry historii zgłoszeń"
                class="flex flex-wrap items-end gap-3 border-t border-base-300 bg-base-200/60 px-5 py-4">
                <div class="min-w-44 flex-1">
                    <label for="portal-request-id" class="field-label">Numer zgłoszenia</label>
                    <input id="portal-request-id" name="request_id" type="text" inputmode="numeric" autocomplete="off"
                        value="{{ $portalRequestId ?? '' }}"
                        @class(['input w-full', 'input-error' => $portalRequestIdInvalid ?? false])
                        @if ($portalRequestIdInvalid ?? false) aria-invalid="true" aria-describedby="portal-request-id-error" @endif>
                </div>
                @if (($portalStates ?? []) !== [])
                    <div class="min-w-44 flex-1">
                        <label for="portal-state" class="field-label">Stan zgłoszenia</label>
                        <select id="portal-state" name="state" class="select w-full">
                            <option value="">Wszystkie stany</option>
                            @foreach ($portalStates as $state)
                                <option value="{{ $state }}" @selected(($portalState ?? null) === $state)>{{ \Formaku\Cms\Services\StateLabels::label($state) }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="btn">Filtruj</button>
                @if ($portalRequestIdInvalid ?? false)
                    <p id="portal-request-id-error" class="w-full text-sm text-error">Wpisz prawidłowy numer zgłoszenia, np. 123.</p>
                @endif
                @if ($filtered)
                    <a href="{{ url('/portal') }}" class="link w-full text-sm">Wyczyść filtry</a>
                @endif
            </form>
            @endif
            @forelse ($records as $record)
                @php
                    $requestTitle = $portalRequestTitles[$record->id] ?? '';
                @endphp
                <a class="portal-row" href="/portal/requests/{{ $record->id }}">
                    <span class="min-w-0">
                        <span class="block font-medium wrap-anywhere">{{ $requestTitle !== '' ? $requestTitle : 'Zgłoszenie #'.$record->id }}</span>
                        <span class="block text-sm text-base-content/70">
                            @if ($requestTitle !== '')Zgłoszenie #{{ $record->id }} · @endif{{ $record->created_at?->locale('pl')->isoFormat('D MMM YYYY') }}
                        </span>
                    </span>
                    @include('formaku::state', ['state' => $record->state, 'states' => $portalWorkflow ?? []])
                </a>
            @empty
                <p class="border-t border-base-300 px-5 py-6 text-base-content/70">
                    {{ $filtered ? 'Brak zgłoszeń pasujących do filtrów.' : 'Nie masz jeszcze zgłoszeń. Opisz sprawę w formularzu, a odpowiedź znajdziesz tutaj.' }}
                </p>
            @endforelse
            @if ($records->hasPages())
                <div class="border-t border-base-300 px-5 py-4">{{ $records->links() }}</div>
            @endif
        </section>
        @endunless
        <form method="post" action="{{ $previewFormUrl ?? '/portal/requests' }}"
            @if ($portalAttachmentsEnabled ?? false) enctype="multipart/form-data" @endif
            id="portal-new-request" class="panel-card scroll-mt-4 p-5 sm:p-6">
            @csrf
            <h2 class="mb-5 text-lg font-semibold">Jak możemy pomóc?</h2>
            @if ($errors->any())
                <p role="alert" class="text-error mb-4">{{ $errors->first() }}</p>
            @endif
            @php
                $fields = [
                    ['key' => 'title', 'label' => 'Temat', 'type' => 'text', 'required' => true, 'maxlength' => 200],
                    ['key' => 'description', 'label' => 'Opis', 'type' => 'textarea', 'required' => true, 'maxlength' => 5000],
                    ...($portalFields ?? []),
                ];
            @endphp
            @foreach ($fields as $field)
                @php
                    $key = $field['key'];
                    $type = $field['type'];
                    $id = 'portal-field-'.$key;
                    $required = $field['required'] ?? false;
                    $invalid = $errors->has($key);
                    $oldValue = old($key);
                    $value = match (true) {
                        is_bool($oldValue) => $oldValue ? '1' : '0',
                        is_scalar($oldValue) => (string) $oldValue,
                        default => '',
                    };
                @endphp
                <div class="mb-4">
                    <label for="{{ $id }}" class="field-label">{{ $field['label'] }}</label>
                    @if ($type === 'textarea')
                        <textarea id="{{ $id }}" name="{{ $key }}" maxlength="{{ $field['maxlength'] }}"
                            @class(['textarea w-full h-32', 'textarea-error' => $invalid])
                            @required($required)
                            @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>{{ $value }}</textarea>
                    @elseif ($type === 'boolean' || $type === 'select')
                        <select id="{{ $id }}" name="{{ $key }}"
                            @class(['select w-full', 'select-error' => $invalid])
                            @required($required)
                            @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
                            <option value="">Wybierz opcję</option>
                            @if ($type === 'boolean')
                                <option value="1" @selected($value === '1')>Tak</option>
                                <option value="0" @selected($value === '0')>Nie</option>
                            @else
                                @foreach ($field['options'] as $option)
                                    <option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>
                                @endforeach
                            @endif
                        </select>
                    @else
                        <input id="{{ $id }}" name="{{ $key }}" type="{{ $type }}" value="{{ $value }}"
                            @class(['input w-full', 'input-error' => $invalid])
                            @isset($field['maxlength']) maxlength="{{ $field['maxlength'] }}" @endisset
                            @if ($type === 'number') step="any" @endif
                            @required($required)
                            @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
                    @endif
                    @error($key)
                        <p id="{{ $id }}-error" class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
            @if ($portalAttachmentsEnabled ?? false)
                @php
                    $attachmentErrors = array_unique(array_merge(
                        $errors->get('_portal_attachments'),
                        ...array_values($errors->get('_portal_attachments.*')),
                    ));
                    $invalidAttachments = $attachmentErrors !== [];
                @endphp
                <div class="mb-4">
                    <label for="portal-attachments" class="field-label">Załączniki do zgłoszenia</label>
                    <input id="portal-attachments" name="_portal_attachments[]" type="file"
                        @if ($portalAttachmentLimits['max_files'] > 1) multiple @endif
                        accept="{{ $portalAttachmentLimits['accept'] }}"
                        @class(['file-input w-full', 'file-input-error' => $invalidAttachments])
                        aria-describedby="portal-attachments-hint{{ $invalidAttachments ? ' portal-attachments-errors' : '' }}"
                        @if ($invalidAttachments) aria-invalid="true" @endif>
                    <p id="portal-attachments-hint" class="mt-1 text-xs text-base-content/70">
                        Możesz dodać maksymalnie {{ $portalAttachmentLimits['max_files'] }}
                        {{ $portalAttachmentLimits['max_files'] === 1 ? 'plik' : 'pliki' }}
                        ({{ implode(', ', array_map('strtoupper', $portalAttachmentLimits['types'])) }}).
                        Limit na plik wynosi {{ $portalAttachmentLimits['max_mib'] }} MiB.
                    </p>
                    @if ($invalidAttachments)
                        <ul id="portal-attachments-errors" class="mt-1 text-sm text-error">
                            @foreach ($attachmentErrors as $attachmentError)
                                <li>{{ $attachmentError }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
            <button type="submit" class="btn btn-primary mt-1">{{ isset($previewFormUrl) ? 'Sprawdź próbne dane' : 'Wyślij zgłoszenie' }}</button>
        </form>
    </div>
    </div>
@endsection

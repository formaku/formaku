@extends('formaku::layout', ['title' => $record['data']['title'] ?? 'Zgłoszenie'])

@section('content')
    <div class="portal mx-auto max-w-3xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="/portal" class="link link-hover text-primary">← Wszystkie zgłoszenia</a>
        @include('formaku::logout')
    </div>
    <article class="panel-card p-5 sm:p-8">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-base-content/70">
            @include('formaku::state', ['state' => $record['state'], 'states' => $portalWorkflow ?? []])
            <span>Zgłoszenie #{{ $record['id'] }}</span>
        </div>
        <h1 class="mt-3 text-2xl font-semibold tracking-tight wrap-anywhere sm:text-3xl">{{ $record['data']['title'] ?? 'Zgłoszenie' }}</h1>
        @if (isset($sharedReply))
            <section aria-labelledby="portal-reply-heading" class="portal-reply">
                <h2 id="portal-reply-heading" class="font-semibold">Odpowiedź na zgłoszenie</h2>
                <p class="mt-2 whitespace-pre-wrap wrap-anywhere">{{ $sharedReply }}</p>
            </section>
        @endif
        <p class="mt-5 whitespace-pre-wrap wrap-anywhere">{{ $record['data']['description'] ?? '' }}</p>
        @if (! empty($portalFields))
            <dl class="mt-6 grid gap-x-8 gap-y-4 border-t border-base-300 pt-6 sm:grid-cols-2">
                @foreach ($portalFields as $field)
                    @php($value = $record['data'][$field['key']] ?? null)
                    @if (is_scalar($value))
                        <div>
                            <dt class="text-sm text-base-content/70 wrap-anywhere">{{ $field['label'] }}</dt>
                            <dd class="whitespace-pre-wrap wrap-anywhere">{{ $field['type'] === 'boolean' ? ((bool) $value ? 'Tak' : 'Nie') : $value }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        @endif
        @if (! empty($portalAttachments))
            <section aria-labelledby="portal-request-attachments-heading" class="mt-6 border-t border-base-300 pt-6">
                <h2 id="portal-request-attachments-heading" class="font-semibold">Załączniki do zgłoszenia</h2>
                <ul class="mt-2 space-y-2">
                    @foreach ($portalAttachments as $attachment)
                        <li class="text-sm">
                            <a href="{{ $attachment['url'] }}" class="link wrap-anywhere" download>{{ $attachment['name'] }}</a>
                            <span class="ml-2 text-xs text-base-content/70">{{ (int) ceil($attachment['size'] / 1024) }} KiB</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
    </div>
@endsection

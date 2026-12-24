@php($step = \Formaku\Cms\Services\StateLabels::step($state, $states ?? []))
<span class="state-mark"@if ($step === 3) data-tone="live"@endif>
    <svg viewBox="0 0 14 14" width="14" height="14" aria-hidden="true">
        <rect width="5" height="3" y="10" rx="0.9"/>
        <rect width="9" height="3" y="5.5" rx="0.9"@if ($step < 2) opacity="0.22"@endif/>
        <rect width="14" height="3" y="1" rx="0.9"@if ($step < 3) opacity="0.22"@endif/>
    </svg>
    <span>{{ \Formaku\Cms\Services\StateLabels::label($state) }}</span>
</span>

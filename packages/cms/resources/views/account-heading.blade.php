<div class="flex items-baseline justify-between gap-4">
    <h1 class="text-2xl font-semibold tracking-tight">{{ $heading }}</h1>
    @foreach (\Formaku\Cms\Services\AccountLanguage::NAMES as $language => $name)
        @if ($language !== $pageLanguage)
            <a href="?{{ http_build_query(['lang' => $language] + request()->query()) }}" lang="{{ $language }}" hreflang="{{ $language }}"
                class="link link-hover text-sm">{{ $name }}</a>
        @endif
    @endforeach
</div>

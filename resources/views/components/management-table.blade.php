@props(['label'])

<div class="vh-surface overflow-x-auto focus-visible:outline-indigo-500" tabindex="0" role="region" aria-label="{{ $label }}">
    <table class="vh-table">
        <caption class="sr-only">{{ $label }}</caption>
        {{ $slot }}
    </table>
</div>
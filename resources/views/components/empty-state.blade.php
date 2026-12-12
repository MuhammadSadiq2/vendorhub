@props(['title'])

<div {{ $attributes->class('vh-surface p-6 text-center sm:p-8') }}>
    <p class="font-semibold">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-3 text-sm text-slate-600">{{ $slot }}</div>
    @endif
</div>

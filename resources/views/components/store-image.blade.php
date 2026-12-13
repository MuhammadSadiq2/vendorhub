@props(['path', 'alt' => '', 'eager' => false])

<div {{ $attributes->class('relative grid overflow-hidden place-items-center bg-slate-100 text-indigo-300') }}>
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" class="h-1/4 max-h-16 w-1/4 max-w-16">
        <rect x="3" y="3" width="18" height="18" rx="3"/>
        <circle cx="8.5" cy="8.5" r="1.5"/>
        <path d="m21 16-5-5L5 21"/>
    </svg>
    @if (filled($path) && !in_array($path, ['images/default-product.png', 'images/default-category.png'], true))
        <img src="{{ asset('storage/' . $path) }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}"
             class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
    @endif
</div>
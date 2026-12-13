@php
    $admin = auth()->user()?->hasRole('admin') ?? false;
    // Public product authorization resolves the category. Admin authorization can bypass that lookup.
    $availability = match (true) {
        !$product->is_active => 'unavailable',
        $product->stock < 1 => 'out of stock',
        $product->category_id === null => 'in stock',
        !$product->relationLoaded('category') => null,
        $product->isAvailable() => 'in stock',
        default => 'unavailable',
    };
@endphp

<x-site-layout :title="$product->name" :admin="$admin">
    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-700 hover:underline"><span aria-hidden="true">←</span> All products</a>

    <article class="vh-surface mt-5 grid gap-7 p-4 sm:p-7 lg:grid-cols-2 lg:gap-12">
        <x-store-image :path="$product->image" :alt="$product->name" eager class="aspect-square rounded-xl" />
        <div class="self-center px-2 pb-4 sm:px-4">
            <h1 class="vh-heading break-words">{{ $product->name }}</h1>
            <p class="mt-4 text-3xl font-extrabold tabular-nums">${{ number_format($product->price, 2) }}</p>

            @if ($availability !== null)
                <div class="mt-3"><x-status-label :value="$availability" /></div>
            @endif

            @if (filled($product->description))
                <p class="mt-5 whitespace-pre-line break-words leading-relaxed text-slate-600">{{ $product->description }}</p>
            @endif

            @if ($availability !== null)
                <x-purchase-form :product="$product" :availability="$availability" class="mt-7 max-w-sm" />
            @else
                <a href="{{ route('products.index', ['category_id' => $product->category_id]) }}" class="vh-button vh-button-secondary mt-7">Check availability in catalog</a>
            @endif
        </div>
    </article>
</x-site-layout>
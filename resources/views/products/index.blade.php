@php
    $admin = auth()->user()?->hasRole('admin') ?? false;
    $filtered = filled($search) || filled($category_id) || $status !== 'all';
@endphp

<x-site-layout title="Products" :admin="$admin">
    <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="vh-heading">{{ $admin ? 'Products' : 'Shop the catalog' }}</h1>
            @if ($admin)
                <p class="mt-2 text-sm text-slate-600">Manage listings, pricing, and stock.</p>
            @else
                <p class="mt-2 text-slate-600">Browse products or narrow your search by category.</p>
            @endif
        </div>
        @if ($admin)
            <a href="{{ route('products.create') }}" class="vh-button vh-button-primary">Add product</a>
        @endif
    </header>
    <x-validation-summary />

    <form id="catalog-filters" action="{{ route('products.index') }}" method="GET" class="vh-surface mb-6 flex flex-wrap items-end gap-3 p-4 sm:p-5">
        <div class="min-w-0 basis-full sm:flex-1">
            <label for="search" class="mb-1.5 block text-sm font-semibold">Product name</label>
            <input type="search" name="search" id="search" value="{{ $search }}" maxlength="255" class="vh-input w-full">
        </div>
        <div class="w-full sm:w-48">
            <label for="category_id" class="mb-1.5 block text-sm font-semibold">Category</label>
            <select name="category_id" id="category_id" class="vh-input w-full">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($category_id == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        @if ($admin)
            <div>
                <label for="status" class="mb-1.5 block text-sm font-semibold">Status</label>
                <select name="status" id="status" class="vh-input">
                    <option value="all" @selected($status === 'all')>All</option>
                    <option value="1" @selected($status === '1')>Active</option>
                    <option value="0" @selected($status === '0')>Inactive</option>
                </select>
            </div>
        @endif
        <button type="submit" class="vh-button vh-button-primary">Apply filters</button>
        @if ($filtered)
            <a href="{{ route('products.index') }}" class="vh-button vh-button-secondary">Clear filters</a>
        @endif
    </form>

    @if ($products->isEmpty())
        <x-empty-state title="No products found">
            @if ($filtered)
                Try a different product name or category, or clear the filters above.
            @else
                There are no products to display right now.
            @endif
        </x-empty-state>
    @elseif ($admin)
        <p class="mb-3 text-sm text-slate-600">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
        @include('products.management-table')
    @else
        <p class="mb-4 text-sm font-semibold text-slate-600">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
        <div class="grid grid-cols-1 gap-3 min-[360px]:grid-cols-2 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($products as $product)
                @php($availability = $product->stock > 0 ? 'in stock' : 'out of stock')
                <article class="vh-surface flex min-w-0 flex-col overflow-hidden">
                    <a href="{{ route('products.show', $product) }}" class="block focus-visible:outline-offset-[-4px]" aria-label="View {{ $product->name }}">
                        <x-store-image :path="$product->image" class="aspect-[4/3]" />
                    </a>
                    <div class="flex flex-1 flex-col p-3 sm:p-5">
                        <h2 class="break-words text-base font-bold sm:text-lg"><a href="{{ route('products.show', $product) }}" class="hover:text-indigo-700 hover:underline">{{ $product->name }}</a></h2>
                        @if (filled($product->description))
                            <p class="mt-1 line-clamp-2 break-words text-sm text-slate-600">{{ $product->description }}</p>
                        @endif
                        <div class="mt-auto">
                            <div class="flex flex-col items-start gap-2 py-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:py-4">
                                <p class="text-lg font-extrabold tabular-nums sm:text-xl">${{ number_format($product->price, 2) }}</p>
                                <x-status-label :value="$availability" />
                            </div>
                            <x-purchase-form :product="$product" :availability="$availability" />
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div class="mt-6">{{ $products->links() }}</div>
</x-site-layout>

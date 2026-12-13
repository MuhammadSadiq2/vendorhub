@php($admin = auth()->user()?->hasRole('admin') ?? false)

<x-site-layout title="Categories" :admin="$admin">
    <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="vh-heading">{{ $admin ? 'Categories' : 'Shop by category' }}</h1>
            @if ($admin)
                <p class="mt-2 text-sm text-slate-600">Organize products and manage category visibility.</p>
            @endif
        </div>
        @if ($admin)
            <a href="{{ route('categories.create') }}" class="vh-button vh-button-primary">Add category</a>
        @endif
    </header>
    <x-validation-summary />

    <form action="{{ route('categories.index') }}" method="GET" class="vh-surface mb-6 flex flex-wrap items-end gap-3 p-4">
        <div class="w-full sm:max-w-xs">
            <label for="category-search" class="mb-1.5 block text-sm font-semibold">Category name</label>
            <input type="search" id="category-search" name="search" maxlength="255" class="vh-input w-full" value="{{ $current_search }}">
        </div>
        @if ($admin)
            <div>
                <label for="status" class="mb-1.5 block text-sm font-semibold">Status</label>
                <select name="status" id="status" class="vh-input">
                    <option value="all" @selected($current_status === 'all')>All</option>
                    <option value="1" @selected($current_status === '1')>Active</option>
                    <option value="0" @selected($current_status === '0')>Inactive</option>
                </select>
            </div>
        @endif
        <button type="submit" class="vh-button vh-button-primary">Search</button>
        @if (filled($current_search) || $current_status !== 'all')
            <a href="{{ route('categories.index') }}" class="vh-button vh-button-secondary">Clear filters</a>
        @endif
    </form>

    @if ($categories->isEmpty())
        <x-empty-state title="No categories found">
            @if (filled($current_search) || $current_status !== 'all')
                Try a different category name or clear the filters.
            @else
                There are no categories to browse right now.
            @endif
        </x-empty-state>
    @elseif ($admin)
        <p class="mb-3 text-sm text-slate-600">{{ $categories->total() }} {{ Str::plural('category', $categories->total()) }}</p>
        @include('category.management-table')
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="vh-surface overflow-hidden hover:border-indigo-400">
                    <x-store-image :path="$category->image" class="aspect-[16/9]" />
                    <div class="p-5">
                        <h2 class="break-words text-xl font-bold">{{ $category->name }}</h2>
                        @if (filled($category->description))
                            <p class="mt-1 line-clamp-2 break-words text-sm text-slate-600">{{ $category->description }}</p>
                        @endif
                        <span class="mt-4 block text-sm font-semibold text-indigo-700">View category <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-6">{{ $categories->links() }}</div>
</x-site-layout>
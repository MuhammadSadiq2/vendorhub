<x-site-layout :title="$category->name" :admin="true">
    <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-indigo-700 hover:underline"><span aria-hidden="true">←</span> All categories</a>

    <article class="vh-surface mt-5 grid items-center gap-6 p-4 sm:p-7 lg:grid-cols-2 lg:gap-10">
        <x-store-image :path="$category->image" :alt="$category->name" eager class="aspect-[4/3] rounded-xl" />
        <div class="px-2 pb-3 sm:px-4">
            <h1 class="vh-heading break-words">{{ $category->name }}</h1>
            @if (filled($category->description))
                <p class="mt-4 whitespace-pre-line break-words leading-relaxed text-slate-600">{{ $category->description }}</p>
            @endif
            @if (auth()->user()?->hasRole('admin'))
                <p class="mt-4 break-all text-sm text-slate-600">Slug: {{ $category->slug }}</p>
                <div class="mt-2"><x-status-label :value="$category->is_active ? 'active' : 'inactive'" /></div>
            @endif
            <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="vh-button vh-button-primary mt-6">Browse products <span aria-hidden="true" class="ml-2">→</span></a>
        </div>
    </article>
</x-site-layout>

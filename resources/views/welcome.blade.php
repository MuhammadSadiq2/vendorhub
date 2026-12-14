<x-site-layout>
    <section class="relative isolate overflow-hidden rounded-3xl bg-slate-950 text-white">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800"></div>
        <div class="grid items-center gap-8 px-6 py-10 sm:px-12 sm:py-16 lg:grid-cols-[1.2fr_1fr] lg:gap-14">
            <div>
                <h1 class="max-w-xl text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">Find it on VendorHub.</h1>
                <p class="mt-4 max-w-sm text-lg text-indigo-100">Explore the catalog by product or category, then keep your picks together in one cart.</p>
                <a href="{{ route('products.index') }}" class="vh-button mt-7 bg-white text-indigo-900 hover:bg-indigo-100">
                    Browse the catalog <span aria-hidden="true" class="ml-2">→</span>
                </a>
            </div>
            <div class="rounded-2xl border border-indigo-300/30 bg-indigo-950/70 p-5 sm:p-7">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="mb-5 h-8 w-8 text-indigo-200">
                    <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>
                </svg>
                <form action="{{ route('products.index') }}" method="GET">
                    <label for="home-search" class="text-xl font-bold">Looking for something?</label>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <input id="home-search" type="search" name="search" maxlength="255" placeholder="Enter a product name" class="vh-input min-w-0 flex-1 bg-white">
                        <button type="submit" class="vh-button vh-button-primary">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="mt-10 sm:mt-12" aria-labelledby="home-categories">
        <h2 id="home-categories" class="mb-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Shop by category</h2>

        @if ($categories->isEmpty())
            <x-empty-state title="No categories to browse yet">
                <a href="{{ route('products.index') }}" class="vh-button vh-button-secondary">Browse all products</a>
            </x-empty-state>
        @else
            <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
                @foreach ($categories as $category)
                    <li class="min-w-0">
                        <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
                           class="vh-surface block h-full overflow-hidden hover:border-indigo-400">
                            <x-store-image :path="$category->image" class="aspect-[4/3]" />
                            <span class="block break-words px-4 py-3 text-sm font-bold text-slate-900">{{ $category->name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-10 sm:mt-12" aria-labelledby="home-products">
        <header class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 id="home-products" class="text-2xl font-extrabold tracking-tight sm:text-3xl">Latest products</h2>
            <a href="{{ route('products.index') }}" class="vh-button vh-button-secondary">
                View all products <span aria-hidden="true" class="ml-2">&rarr;</span>
            </a>
        </header>

        @if ($products->isEmpty())
            <x-empty-state title="No products in stock right now" />
        @else
            <ul class="grid grid-cols-1 gap-3 min-[360px]:grid-cols-2 sm:gap-4 md:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <li class="min-w-0">
                        <a href="{{ route('products.show', $product) }}"
                           class="vh-surface flex h-full flex-col overflow-hidden hover:border-indigo-400">
                            <x-store-image :path="$product->image" class="aspect-[4/3]" />
                            <div class="flex flex-1 flex-col px-3 py-3 sm:px-4">
                                <h3 class="break-words text-sm font-bold sm:text-base">{{ $product->name }}</h3>
                                <p class="mt-auto pt-2 font-extrabold tabular-nums text-indigo-800">${{ number_format($product->price, 2) }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-site-layout>

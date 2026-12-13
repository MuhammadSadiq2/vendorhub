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

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <a href="{{ auth()->check() ? route('categories.index') : route('products.index') . '#catalog-filters' }}" class="vh-surface block p-5 hover:border-indigo-400">
            <span class="font-bold text-indigo-700">Shop by category <span aria-hidden="true">→</span></span>
            <span class="mt-1 block text-sm text-slate-600">Narrow the catalog to what you’re looking for.</span>
        </a>
        <a href="{{ route('cart.index') }}" class="vh-surface block p-5 hover:border-indigo-400">
            <span class="font-bold text-indigo-700">Your cart <span aria-hidden="true">→</span></span>
            <span class="mt-1 block text-sm text-slate-600">Review your picks before placing an order.</span>
        </a>
    </div>
</x-site-layout>

<x-site-layout>
    <section class="vh-surface grid items-center gap-8 overflow-hidden p-7 sm:p-12 lg:grid-cols-[1.5fr_1fr]">
        <div>
            <h1 class="max-w-xl text-4xl font-extrabold tracking-tight sm:text-6xl">Shop VendorHub</h1>
            <p class="mt-4 max-w-md text-lg leading-relaxed text-slate-600">
                Search the catalog, filter by category, and add products to your cart.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="vh-button vh-button-primary">Browse products</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="vh-button vh-button-secondary">{{ auth()->user()->hasRole('admin') ? 'Manage orders' : 'View orders' }}</a>
                @else
                    <a href="{{ route('login') }}" class="vh-button vh-button-secondary">Sign in</a>
                @endauth
            </div>
        </div>
        <div class="rounded-xl bg-indigo-50 p-5 text-indigo-950 sm:p-7">
            <h2 class="text-lg font-bold">Find a product</h2>
            <form action="{{ route('products.index') }}" method="GET" class="mt-4 space-y-3">
                <label for="home-search" class="block text-sm font-medium">Product name</label>
                <input id="home-search" type="search" name="search" maxlength="255" class="vh-input w-full">
                <button type="submit" class="vh-button vh-button-primary">Search catalog</button>
            </form>
        </div>
    </section>
</x-site-layout>

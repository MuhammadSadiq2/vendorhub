@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('admin');
    $cartQuantity = array_sum(session('cart', []));
    $links = $admin
        ? [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Products', 'products.index', 'products.*'],
            ['Categories', 'categories.index', 'categories.*'],
            ['Orders', 'orders.index', 'orders.*'],
            ['Users', 'users.index', 'users.*'],
        ]
        : [
            ['Shop', 'products.index', 'products.*'],
            ['Categories', 'categories.index', 'categories.*'],
            ['Cart', 'cart.index', 'cart.*'],
        ];

    if ($user && !$admin) {
        if (!$isAdmin) {
            $links[] = ['Orders', 'orders.index', 'orders.*'];
        }

        $links[] = [$isAdmin ? 'Admin panel' : 'Dashboard', 'dashboard', 'dashboard'];
    }
@endphp

<header class="{{ $admin ? 'bg-slate-900 text-white' : 'border-b border-slate-200 bg-white' }}"
        x-data="{ open: false }"
        @keydown.escape="if (open) { open = false; $refs.toggle.focus() }">
    <div class="{{ $admin ? 'px-4 lg:px-5' : 'vh-container' }} flex flex-wrap items-center gap-x-6 py-3 {{ $admin ? 'lg:block lg:py-6' : '' }}">
        <x-brand />
        @if ($admin)
            <span class="ml-2 text-xs font-semibold text-slate-300 lg:ml-12 lg:block">Administration</span>
        @endif

        <button type="button" class="ml-auto rounded-lg border px-3 py-2 text-sm font-semibold lg:hidden"
                x-ref="toggle" @click="open = !open" :aria-expanded="open.toString()"
                aria-controls="site-navigation" aria-expanded="false">
            Menu
        </button>

        <nav id="site-navigation" aria-label="{{ $admin ? 'Administration' : 'Main navigation' }}"
             class="hidden w-full flex-wrap gap-1 pt-3 lg:flex {{ $admin ? 'lg:flex-col lg:pt-8' : 'lg:w-auto lg:flex-1 lg:items-center lg:pt-0' }}"
             :class="{ 'hidden': !open, 'flex': open }">
            @if ($admin)
                <p class="w-full px-3 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-400">Management</p>
            @endif
            @foreach ($links as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif
                   class="{{ $admin ? 'vh-admin-link' : 'vh-nav-link' }}">
                    {{ $label }}
                    @if ($route === 'cart.index')
                        <span class="ms-2 rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-bold tabular-nums text-indigo-900">
                            {{ $cartQuantity }}<span class="sr-only"> {{ Str::plural('item', $cartQuantity) }}</span>
                        </span>
                    @endif
                </a>
            @endforeach

            <div class="flex flex-wrap items-center gap-1 {{ $admin ? 'mt-4 border-t border-slate-700 pt-4 lg:flex-col lg:items-stretch' : 'lg:ml-auto' }}">
                @if ($admin)
                    <p class="w-full px-3 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-400">Account and store</p>
                    <a href="{{ url('/') }}" class="vh-admin-link">View storefront <span aria-hidden="true">&nearr;</span></a>
                    <a href="{{ route('cart.index') }}" class="vh-admin-link">Cart</a>
                @endif
                @auth
                    <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif
                       class="{{ $admin ? 'vh-admin-link' : 'vh-nav-link' }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="{{ $admin ? 'vh-admin-link w-full text-left' : 'vh-nav-link' }}">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="vh-nav-link">Sign in</a>
                    <a href="{{ route('register') }}" class="vh-button vh-button-primary">Create account</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

@php
    $user = auth()->user();
    $admin = $user->hasRole('admin');
@endphp

<x-site-layout title="Dashboard" :admin="$admin">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="vh-heading">{{ $admin ? 'Admin dashboard' : 'Your account' }}</h1>
            <p class="mt-2 text-slate-600">Welcome, {{ $user->name }}.</p>
        </div>
        @if ($admin)
            <a href="{{ route('products.create') }}" class="vh-button vh-button-primary">Add product</a>
        @endif
    </header>

    @if ($admin)
        <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Store metrics">
            @foreach ([
                ['Total Products', $metrics['products'], 'products.index', 'Manage products'],
                ['Total Categories', $metrics['categories'], 'categories.index', 'Manage categories'],
                ['Pending Orders', $metrics['pendingOrders'], 'orders.index', 'Manage orders'],
                ['Total Customers', $metrics['customers'], 'users.index', 'Manage users'],
            ] as [$label, $count, $route, $action])
                <li>
                    <a href="{{ route($route) }}" class="vh-surface block h-full p-5 hover:border-indigo-400">
                        <h2 class="text-sm font-semibold text-slate-600">{{ $label }}</h2>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight tabular-nums">{{ number_format($count) }}</p>
                        <p class="mt-4 text-sm font-semibold text-indigo-700">{{ $action }} <span aria-hidden="true">&rarr;</span></p>
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <ul class="vh-surface divide-y divide-slate-200">
            @foreach ([
                ['Shop', 'products.index', 'Browse products and filter the catalog.'],
                ['Cart', 'cart.index', 'Review items before placing an order.'],
                ['Your orders', 'orders.index', 'Review your order history and status.'],
                ['Profile', 'profile.edit', 'Update your account information and password.'],
            ] as [$label, $route, $description])
                <li>
                    <a href="{{ route($route) }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-slate-50">
                        <div>
                            <h2 class="text-lg font-bold text-indigo-700">{{ $label }}</h2>
                            <p class="mt-2 text-sm text-slate-600">{{ $description }}</p>
                        </div>
                        <span aria-hidden="true" class="text-lg text-indigo-700">&rarr;</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-site-layout>

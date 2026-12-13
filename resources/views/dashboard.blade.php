@php
    $user = auth()->user();
    $admin = $user->hasRole('admin');
    $destinations = $admin
        ? [
            ['Products', 'products.index', 'Manage listings, inventory, and availability.'],
            ['Categories', 'categories.index', 'Organize products and manage category visibility.'],
            ['Orders', 'orders.index', 'Review orders and update their status.'],
            ['Users', 'users.index', 'Review accounts and manage access.'],
        ]
        : [
            ['Shop', 'products.index', 'Browse products and filter the catalog.'],
            ['Cart', 'cart.index', 'Review items before placing an order.'],
            ['Your orders', 'orders.index', 'Review your order history and status.'],
            ['Profile', 'profile.edit', 'Update your account information and password.'],
        ];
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

    <ul class="vh-surface divide-y divide-slate-200">
        @foreach ($destinations as [$label, $route, $description])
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
</x-site-layout>

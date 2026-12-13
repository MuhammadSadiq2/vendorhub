@php($admin = auth()->user()->hasRole('admin'))

<x-site-layout :title="$admin ? 'Orders' : 'Your orders'" :admin="$admin">
    <header class="mb-6">
        <h1 class="vh-heading">{{ $admin ? 'Orders' : 'Your orders' }}</h1>
        <p class="mt-2 text-sm text-slate-600">{{ $admin ? 'Review customer orders and fulfillment status.' : 'Review your order history and track each order’s status.' }}</p>
    </header>

    @if ($orders->isEmpty())
        <x-empty-state title="No orders yet">
            @unless ($admin)
                <a href="{{ route('products.index') }}" class="vh-button vh-button-primary">Browse products</a>
            @endunless
        </x-empty-state>
    @elseif ($admin)
        <x-management-table label="Customer orders">
            <thead>
                <tr><th scope="col">Order</th><th scope="col">Customer</th><th scope="col">Placed</th><th scope="col">Status</th><th scope="col">Total</th><th scope="col">Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <th scope="row">#{{ $order->id }}</th>
                        <td>{{ $order->user?->name ?? 'Deleted customer' }}</td>
                        <td class="whitespace-nowrap"><time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('M j, Y') }}</time></td>
                        <td><x-status-label :value="$order->status" /></td>
                        <td class="font-semibold tabular-nums">${{ number_format($order->total, 2) }}</td>
                        <td><a href="{{ route('orders.show', $order) }}" class="vh-row-action" aria-label="View order {{ $order->id }}">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </x-management-table>
    @else
        <ul class="vh-surface divide-y divide-slate-200">
            @foreach ($orders as $order)
                <li class="flex flex-wrap items-center justify-between gap-4 p-5">
                    <div>
                        <h2 class="font-bold">Order #{{ $order->id }}</h2>
                        <time datetime="{{ $order->created_at->toIso8601String() }}" class="text-sm text-slate-600">{{ $order->created_at->format('M j, Y') }}</time>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-status-label :value="$order->status" />
                        <span class="font-semibold tabular-nums">${{ number_format($order->total, 2) }}</span>
                        <a href="{{ route('orders.show', $order) }}" class="vh-button vh-button-secondary" aria-label="View order {{ $order->id }}">View order</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
    <div class="mt-5">{{ $orders->links() }}</div>
</x-site-layout>
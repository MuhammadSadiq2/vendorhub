@php
    $admin = auth()->user()->hasRole('admin');
    $nextStatus = match ($order->status) {
        'pending' => 'confirmed',
        'confirmed' => 'delivered',
        default => null,
    };
@endphp

<x-site-layout :title="'Order #' . $order->id" :admin="$admin">
    <a href="{{ route('orders.index') }}" class="vh-back">← {{ $admin ? 'All orders' : 'Your orders' }}</a>
    <header class="mb-6 mt-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="vh-heading">Order #{{ $order->id }}</h1>
            <x-status-label :value="$order->status" />
        </div>
        <p class="mt-2 text-sm text-slate-600">Placed <time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('M j, Y, H:i') }}</time></p>
    </header>
    <x-validation-summary />

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_19rem]">
        <x-management-table label="Order items">
            <thead><tr><th scope="col">Product</th><th scope="col">Qty</th><th scope="col">Unit price</th><th scope="col">Subtotal</th></tr></thead>
            <tbody>
                @forelse ($order->items as $item)
                    <tr>
                        <th scope="row">{{ $item->product_name }}</th>
                        <td>{{ $item->quantity }}</td>
                        <td class="tabular-nums">${{ number_format($item->price, 2) }}</td>
                        <td class="font-semibold tabular-nums">${{ number_format($item->getOrderItemTotal(), 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No line items recorded.</td></tr>
                @endforelse
            </tbody>
        </x-management-table>

        <aside class="vh-surface space-y-4 p-5" aria-labelledby="order-summary-title">
            <h2 id="order-summary-title" class="text-lg font-bold">Order summary</h2>
            <dl class="space-y-3 text-sm">
                @if ($admin)
                    <div class="flex justify-between gap-4"><dt class="text-slate-600">Customer</dt><dd>{{ $order->user?->name ?? 'Deleted customer' }}</dd></div>
                @endif
                <div class="flex justify-between gap-4 border-t border-slate-200 pt-3 font-bold">
                    <dt>Total</dt><dd class="tabular-nums">${{ number_format($order->total, 2) }}</dd>
                </div>
            </dl>

            @if ($nextStatus)
                @can('updateStatus', [$order, $nextStatus])
                    <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="newStatus" value="{{ $nextStatus }}">
                        <x-primary-button class="w-full">{{ $nextStatus === 'confirmed' ? 'Confirm order' : 'Mark as delivered' }}</x-primary-button>
                    </form>
                @endcan
            @endif
            @can('cancel', $order)
                <form action="{{ route('orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Cancel this order?')">
                    @csrf
                    @method('PUT')
                    <x-danger-button class="w-full">Cancel order</x-danger-button>
                </form>
            @endcan
        </aside>
    </div>
</x-site-layout>
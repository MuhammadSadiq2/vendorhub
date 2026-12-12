<x-site-layout title="Orders" :admin="true">
    <div class="vh-existing">
        <h1>Orders</h1>
        <div class="overflow-x-auto"><table class="w-full bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    @if(Auth::user()->hasRole('admin'))
                    <th>User</th>
                    @endif
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        @if(Auth::user()->hasRole('admin'))
                        <td>{{ $order->user?->name ?? 'Deleted User' }}</td>
                        @endif
                        <td>{{ $order->total }}</td>
                        <td><x-status-label :value="$order->status" /></td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        @if ($orders->isEmpty())
            <x-empty-state title="No orders yet" />
        @endif
        {{ $orders->links() }}
    </div>
</x-site-layout>

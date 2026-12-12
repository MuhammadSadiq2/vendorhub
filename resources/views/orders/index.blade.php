<table>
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
                <td>{{ $order->status }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('orders.show', $order->id) }}">View</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $orders->links() }}
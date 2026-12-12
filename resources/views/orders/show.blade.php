<x-site-layout title="Order details" :admin="true">
    <div class="vh-existing">
        <h1>Order {{ $order->id }}</h1>
        <div class="overflow-x-auto"><table class="w-full bg-white">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}$</td>
                        <td>{{ $item->getOrderItemTotal()}}$</td>
                    </tr>
                @endforeach
            </tbody>

        </table></div>
        @if (Auth::user()->hasRole('admin'))
        <p><b>User name:</b> {{ $order->user->name }}</p>
        @endif
        <p><b>Total:</b> {{ $order->total }}</p>

        <p><b>Status:</b> <x-status-label :value="$order->status" /></p>
        @if (auth()->user()->can('updateStatus', [$order, 'confirmed']) || auth()->user()->can('updateStatus', [$order, 'delivered']))
        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
                    @switch($order->status)
                        @case('pending')
                            <input type="hidden" name="newStatus" value="confirmed">
                            <input type="submit" value="Confirm Order" >
                            @break
                        @case('confirmed')
                            <input type="hidden" name="newStatus" value="delivered">
                            <input type="submit" value="Deliver Order" >
                            @break

                        @default
                    @endswitch
        </form>
        @endif
        @can('cancel', $order)
        <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit">Cancel</button>
                </form>
        @endcan
        <p><b>Created At:</b> {{ $order->created_at->format('Y-m-d H:i') }}</p>
        <br><a href="{{ route('orders.index') }}">Back</a>
    </div>
</x-site-layout>

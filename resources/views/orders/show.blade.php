<h1>Order {{ $order->id }}</h1>
<table>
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
    
</table>
@if (Auth::user()->hasRole('admin'))
<p><b>User name:</b> {{ $order->user->name }}</p>
@endif
<p><b>Total:</b> {{ $order->total }}</p>

<p><b>Status:</b> {{ $order->status }}</p>
@if(Auth::user()->hasRole('admin'))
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
@if(Auth::user()->id == $order->user_id && $order->status == 'pending')
<form action="{{ route('orders.cancel', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit">Cancel</button>
        </form>
@endif
<p><b>Created At:</b> {{ $order->created_at->format('Y-m-d H:i') }}</p>
<br><a href="{{ route('orders.index') }}">Back</a>


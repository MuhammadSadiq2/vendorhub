<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
</head>
<body>

    <h1>Shopping Cart</h1>

    @if(session('error'))
        <div>
            {{ session('error') }}
        </div>
    @endif

    @if($products->isEmpty())
        <p>Your cart is empty.</p>

        <a href="{{ route('products.index') }}">
            Continue Shopping
        </a>
    @else

        @php
            $total = 0;
            $hasUnavailableProducts = false;
        @endphp

        <table border="1">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)

                    @php
                        $quantity = $cart[$product->id];
                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;
                        $isAvailable = $product->isAvailable();

                        if (!$isAvailable) {
                            $hasUnavailableProducts = true;
                        }
                    @endphp

                    <tr>
                        <td>
                            {{ $product->name }}

                            @if(!$isAvailable)
                                <span style="color: red;">
                                    (Unavailable)
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $product->price }}
                        </td>

                        <td>
                            <form action="{{ route('cart.updateQuantity', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')

                                <input
                                    type="hidden"
                                    name="quantityStatus"
                                    value="decrease"
                                >

                                <button type="submit">-</button>
                            </form>

                            {{ $quantity }}

                            <form action="{{ route('cart.updateQuantity', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')

                                <input
                                    type="hidden"
                                    name="quantityStatus"
                                    value="increase"
                                >

                                <button type="submit" @disabled(!$isAvailable)>
                                    +
                                </button>
                            </form>
                        </td>

                        <td>
                            {{ $subtotal }}
                        </td>

                        <td>
                            <form action="{{ route('cart.remove', $product) }}" method="POST">
                                @csrf

                                <button type="submit">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

        <h2>
            Total: {{ $total }}
        </h2>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <button type="submit" @disabled($hasUnavailableProducts)>
                Checkout
            </button>
        </form>

        @if($hasUnavailableProducts)
            <p style="color: red;">
                Please remove unavailable products before checkout.
            </p>
        @endif

    @endif

</body>
</html>
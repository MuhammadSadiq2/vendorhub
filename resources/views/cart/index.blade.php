<x-site-layout title="Shopping cart">
    <div class="vh-existing">
        <h1>Shopping Cart</h1>

            <x-validation-summary />

            @if($products->isEmpty())
                <x-empty-state title="Your cart is empty"><a href="{{ route('products.index') }}">
                    Continue Shopping
                </a></x-empty-state>
            @else

                @php
                    $total = 0;
                    $hasUnavailableProducts = false;
                @endphp

                <div class="overflow-x-auto"><table class="w-full bg-white">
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
                </table></div>

                <h2>
                    Total: {{ $total }}
                </h2>

                @auth
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <button type="submit" @disabled($hasUnavailableProducts)>
                        Checkout
                    </button>
                </form>
                @else
                    <a href="{{ route('login') }}" class="vh-button vh-button-primary">Sign in to place an order</a>
                @endauth

                @if($hasUnavailableProducts)
                    <p style="color: red;">
                        Please remove unavailable products before checkout.
                    </p>
                @endif

            @endif
    </div>
</x-site-layout>

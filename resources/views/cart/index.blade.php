@php
    $total = 0;
    $hasStockIssues = false;
    $hasMissingItems = count($cart) > $products->count();
@endphp

<x-site-layout title="Shopping cart">
    <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <h1 class="vh-heading">Shopping cart</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-700 hover:underline"><span aria-hidden="true">←</span> Continue shopping</a>
    </header>
    <x-validation-summary />

    @if ($hasMissingItems)
        <p role="alert" class="vh-alert border-amber-200 bg-amber-50 text-amber-900">A product in this cart has been removed from the catalog. Ordering from this cart is currently unavailable.</p>
    @endif

    @if ($products->isEmpty())
        <x-empty-state :title="$hasMissingItems ? 'No items to display' : 'Your cart is empty'">
            <p class="mb-4">Browse the catalog to find products for your cart.</p>
            <a href="{{ route('products.index') }}" class="vh-button vh-button-primary">Browse products</a>
        </x-empty-state>
    @else
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <ul class="vh-surface divide-y divide-slate-200" aria-label="Cart items">
                @foreach ($products as $product)
                    @php
                        $quantity = $cart[$product->id];
                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;
                        $available = $product->isAvailable();
                        $stockIssue = !$available || $quantity > $product->stock;
                        $hasStockIssues = $hasStockIssues || $stockIssue;
                    @endphp
                    <li class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-4 p-4 sm:grid-cols-[6rem_minmax(0,1fr)_auto] sm:p-5">
                        <x-store-image :path="$product->image" class="aspect-square rounded-lg" />
                        <div class="min-w-0">
                            <h2 class="break-words text-lg font-bold">
                                @if ($available)
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-700 hover:underline">{{ $product->name }}</a>
                                @else
                                    {{ $product->name }}
                                @endif
                            </h2>
                            <p class="mt-1 text-sm text-slate-600">${{ number_format($product->price, 2) }} each</p>

                            @if ($stockIssue)
                                <p class="mt-2 text-sm font-medium text-rose-800">
                                    @if (!$available)
                                        Unavailable. Remove this item to continue.
                                    @elseif ($product->stock < 1)
                                        Out of stock. Remove this item to continue.
                                    @else
                                        Only {{ $product->stock }} available. Reduce the quantity to continue.
                                    @endif
                                </p>
                            @elseif ($quantity >= $product->stock)
                                <p class="mt-2 text-sm text-slate-600">Maximum available quantity reached.</p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <div class="inline-flex items-center rounded-lg border border-slate-300" role="group" aria-label="Quantity for {{ $product->name }}">
                                    <form method="POST" action="{{ route('cart.updateQuantity', $product) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantityStatus" value="decrease">
                                        <button type="submit" class="h-10 w-10 rounded-l-lg hover:bg-slate-100" aria-label="Decrease quantity of {{ $product->name }}">−</button>
                                    </form>
                                    <span class="min-w-8 text-center text-sm font-semibold tabular-nums">{{ $quantity }}</span>
                                    <form method="POST" action="{{ route('cart.updateQuantity', $product) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantityStatus" value="increase">
                                        <button type="submit" class="h-10 w-10 rounded-r-lg enabled:hover:bg-slate-100 disabled:text-slate-400"
                                                aria-label="Increase quantity of {{ $product->name }}" @disabled(!$available || $quantity >= $product->stock)>+</button>
                                    </form>
                                </div>

                                <form method="POST" action="{{ route('cart.remove', $product) }}">
                                    @csrf
                                    <button type="submit" class="py-2 text-sm font-semibold text-slate-600 underline underline-offset-2 hover:text-rose-700" aria-label="Remove {{ $product->name }}">Remove</button>
                                </form>
                            </div>
                        </div>
                        <p class="col-start-2 text-sm font-bold tabular-nums sm:col-start-auto sm:text-right">
                            <span class="mr-1 text-xs font-medium text-slate-500 sm:mr-0 sm:block">Subtotal</span>
                            ${{ number_format($subtotal, 2) }}
                        </p>
                    </li>
                @endforeach
            </ul>

            <aside class="vh-surface p-5 sm:p-6" aria-labelledby="order-summary">
                <h2 id="order-summary" class="text-xl font-bold">Order summary</h2>
                <dl class="my-5 flex justify-between gap-3 border-y border-slate-200 py-4 font-bold">
                    <dt>Total</dt>
                    <dd class="tabular-nums">${{ number_format($total, 2) }}</dd>
                </dl>

                @auth
                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf
                        <button type="submit" class="vh-button vh-button-primary w-full" @disabled($hasStockIssues || $hasMissingItems)>Place order</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="vh-button vh-button-primary w-full">Sign in to place an order</a>
                @endauth

                @if ($hasStockIssues)
                    <p class="mt-3 text-sm text-rose-800">Update the affected items before placing your order.</p>
                @endif
            </aside>
        </div>
    @endif

    <script>
        window.addEventListener('pageshow', (event) => {
            if (event.persisted === true) {
                window.location.reload();
            }
        });
    </script>
</x-site-layout>

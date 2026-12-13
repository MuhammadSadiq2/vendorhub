@props(['product', 'availability'])

<form method="POST" action="{{ route('cart.add', $product) }}" {{ $attributes }}>
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="vh-button vh-button-primary w-full" @disabled($availability !== 'in stock')>
        {{ $availability === 'in stock' ? 'Add to cart' : ucfirst($availability) }}
    </button>
</form>
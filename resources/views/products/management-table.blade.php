<div class="vh-existing overflow-x-auto rounded-xl border border-slate-200 bg-white">
    <table class="w-full">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th>
                <th>Is Active</th><th>Image</th><th>Actions</th><th>Add to Cart</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                @php
                    $availability = match (true) {
                        !$product->is_active => 'unavailable',
                        $product->stock < 1 => 'out of stock',
                        $product->category_id === null => 'in stock',
                        $product->relationLoaded('category') => $product->isAvailable() ? 'in stock' : 'unavailable',
                        default => null,
                    };
                @endphp
                <tr>
                    <td>{{ $product->id }}</td>
                    <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Yes' : 'No' }}</td>
                    <td><x-store-image :path="$product->image" class="h-12 w-12 rounded" /></td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                        </form>
                    </td>
                    <td>
                        @if ($availability !== null)
                            <x-purchase-form :product="$product" :availability="$availability" />
                        @else
                            <form method="POST" action="{{ route('cart.add', $product) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit">Add to cart</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
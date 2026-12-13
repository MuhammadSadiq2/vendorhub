<x-management-table label="Product inventory">
    <thead>
        <tr>
            <th scope="col">ID</th><th scope="col">Name</th><th scope="col">Description</th><th scope="col">Price</th><th scope="col">Stock</th>
            <th scope="col">Is Active</th><th scope="col">Image</th><th scope="col">Actions</th><th scope="col">Add to Cart</th>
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
                <th scope="row"><a href="{{ route('products.show', $product) }}" class="text-indigo-700 hover:underline">{{ $product->name }}</a></th>
                <td>{{ $product->description }}</td>
                <td class="tabular-nums">${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td><x-status-label :value="$product->is_active ? 'active' : 'inactive'" /></td>
                <td><x-store-image :path="$product->image" class="h-12 w-12 rounded" /></td>
                <td>
                    <a href="{{ route('products.edit', $product) }}" class="vh-row-action">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="vh-row-action text-rose-700" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                    </form>
                </td>
                <td>
                    @if ($availability !== null)
                        <x-purchase-form :product="$product" :availability="$availability" />
                    @else
                        <form method="POST" action="{{ route('cart.add', $product) }}">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <x-secondary-button type="submit">Add to cart</x-secondary-button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</x-management-table>

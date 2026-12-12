<x-site-layout title="Products" :admin="true">
    <div class="vh-existing">
        <h1>Products</h1>
        <x-validation-summary />
        <form action="{{ route('products.index') }}" method="GET">
            <label for="search">Search</label>
            <input type="text" name="search" id="search" value="{{ $search }}">
        @if (auth()->user()?->hasRole('admin'))
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
                <option value="1" {{ $status == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $status == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        @endif
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id">
                <option value="" {{ !$category_id ? 'selected' : '' }}>All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit">Search</button>
        </form>
        <div class="overflow-x-auto"><table class="w-full bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Is Active</th>
                    <th>Image</th>
                    @if (auth()->user()?->hasRole('admin'))
        <th>Actions</th>
        @endif
                    <th>Add to Cart</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->is_active ? 'Yes' : 'No' }}</td>
                        <td><img width="50" height="50" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"></td>
                        @if (auth()->user()?->hasRole('admin'))
        <td>
                            <a href="{{ route('products.edit', $product->id) }}">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                            </form>
                        </td>
        @endif
                        <td>
                            @if ($product->isAvailable())
        <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit">Add to Cart</button>
                                <input type="hidden" name="quantity" value="1">
                            </form>
        @else
        <span class="text-sm text-slate-600">Unavailable</span>
        @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        @if (auth()->user()?->hasRole('admin'))
        <a href="{{ route('products.create') }}">Add Product</a>
        @endif
        @if ($products->isEmpty())
            <x-empty-state title="No products found" />
        @endif
        {{ $products->links() }}
    </div>
</x-site-layout>

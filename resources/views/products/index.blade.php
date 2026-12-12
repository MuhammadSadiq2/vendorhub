<form action="{{ route('products.index') }}" method="GET">
    <label for="search">Search</label>
    <input type="text" name="search" id="search" value="{{ $search }}">
    <label for="status">Status</label>
    <select name="status" id="status">
        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
        <option value="1" {{ $status == '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ $status == '0' ? 'selected' : '' }}>Inactive</option>
    </select>
    <label for="category_id">Category</label>
    <select name="category_id" id="category_id">
        <option value="" {{ !$category_id ? 'selected' : '' }}>All</option> 
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit">Search</button>
</form>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Is Active</th>
            <th>Image</th>
            <th>Actions</th>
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
                <td>
                    <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                    
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit">Add to Cart</button>
                        <input type="hidden" name="quantity" value="1">
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('products.create') }}">Add Product</a>
{{ $products->links() }}
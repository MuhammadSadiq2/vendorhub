<x-site-layout title="Edit product" :admin="true">
    <div class="vh-existing">
        <h1>Edit Product</h1>
            <form action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" value="{{ $product->name }}">
                <br>
                <label for="description">Description:</label>
                <input type="text" name="description" id="description" value="{{ $product->description }}">
                <br>
                <label for="price">Price:</label>
                <input type="number" name="price" id="price" value="{{ $product->price }}">
                <br>
                <label for="stock">Stock:</label>
                <input type="number" name="stock" id="stock" value="{{ $product->stock }}">
                <br>
                <label>Image:</label>
                <input type="file" name="image" id="image" accept="image/*">
                <br>
                <label>Is Active:</label>

                <input type="hidden" name="is_active" value="0">

                <input type="checkbox"
                name="is_active"
                value="1"
                {{ $product->is_active ? 'checked' : '' }}>
                <br>
                <label for="category_id">Category:</label>
                <select name="category_id" id="category_id">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-validation-summary />
                <button type="submit">Update</button>
            </form>
    </div>
</x-site-layout>

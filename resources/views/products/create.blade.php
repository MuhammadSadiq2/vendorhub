<x-site-layout title="Add product" :admin="true">
    <div class="vh-existing">
        <h1>Add product</h1>
        <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <label for="name">Name</label>
            <input type="text" name="name" id="name">
            <br>
            <label for="description">Description</label>
            <textarea name="description" id="description"></textarea>
            <br>
            <label for="price">Price</label>
            <input type="number" name="price" id="price">
            <br>
            <label for="stock">Stock</label>
            <input type="number" name="stock" id="stock">
            <br>
            <label>Is Active:</label>

                <input type="hidden" name="is_active" value="0">

                <input type="checkbox" name="is_active" value="1">
            <br>
            <label for="image">Image</label>
            <input type="file" name="image" id="image">
            <br>
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <br>
            <button type="submit">Create</button>
            <x-validation-summary />
        </form>
    </div>
</x-site-layout>

<x-site-layout title="Edit category" :admin="true">
    <div class="vh-existing">
        <h1>Edit category</h1>
        <form method="POST" enctype="multipart/form-data" action="{{route('categories.update', $category->id)}}" >
            @csrf
            @method('PUT')

            <label>Name:</label>
            <input type="text" name="name" value="{{old('name', $category->name)}}">
            <br>
            <label>Description:</label>
            <input type="text" name="description" value="{{old('description', $category->description)}}">
            <br>
            <label>Is Active:</label>
            <input type="checkbox" name="is_active" value="1">
            <br>
            <label>Image:</label>
            <input type="file" name="image" accept="image/*">
            <br>
            <button type="submit">Update</button>
            <x-validation-summary />
        </form>
    </div>
</x-site-layout>

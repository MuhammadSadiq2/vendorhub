<x-site-layout title="Add category" :admin="true">
    <div class="vh-existing">
        <h1>Add category</h1>
        <form enctype="multipart/form-data" method="Post" action="{{route('categories.store')}}" >
            @csrf
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">
            <br>
            <label>Description:</label>
            <input type="text" name="description" value="{{ old('description') }}">
            <br>
            <label>Is Active:</label>
            <input type="checkbox" name="is_active" value="1"  {{ old('is_active') ? 'checked' : '' }}>
            <br>
            <label>Image:</label>
            <input type="file" name="image" accept="image/*">
            <br>
            <button type="submit">Create</button>
            <x-validation-summary />
        </form>
    </div>
</x-site-layout>

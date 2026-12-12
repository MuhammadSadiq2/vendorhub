
<style>
    *{
        font-family:sans-serif;
    }
    thead > tr > th{
        background-color:bisque;
        letter-spacing: 4px;
        font-weight:600;
        font-family: italic;

    }

</style>
<h1 style="text-align:center;">Categories Page</h1>
    
<div>
    <form action="{{ route('categories.index') }}" method="GET">
        @csrf
        <input type="text" name="search" placeholder="Search category" value="{{ $current_search ?? old('search') }}">
        <select name="status" id="status" >
            <option value="all" {{ $current_status == 'all' ? 'selected' : '' }}>All</option>
            <option value="1" {{ $current_status == '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $current_status == '0' ? 'selected' : '' }}>Inactive</option>
        </select>

        <button type="submit">Search</button>
    </form>
</div>

<table style="width: 100%;" border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>slug</th>
            <th>Status</th>
            <th>Actions</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                </td>
                <td>
                    <a href="{{ route('categories.edit', $category->id) }}">Edit</a>
                    
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                    </form>
                </td>
                <td>
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="50" height="50">
                    @else
                        <img src="{{ asset('images/default-category.png') }}" alt="{{ $category->name }}" width="50" height="50">
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div height="100px">
    {{$categories->links()}}
</div>
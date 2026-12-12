<x-site-layout title="Categories" :admin="true">
    <div class="vh-existing">
        <h1>Categories</h1>
        <x-validation-summary />

        <div>
            <form action="{{ route('categories.index') }}" method="GET">
                <label for="category-search">Search</label>
                <input type="text" id="category-search" name="search" placeholder="Search category" value="{{ $current_search ?? old('search') }}">
                @if (auth()->user()?->hasRole('admin'))
                    <label for="status">Status</label>
                    <select name="status" id="status">
                    <option value="all" {{ $current_status == 'all' ? 'selected' : '' }}>All</option>
                    <option value="1" {{ $current_status == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $current_status == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
        @endif

                <button type="submit">Search</button>
            </form>
        </div>

        <div class="overflow-x-auto"><table class="w-full bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>slug</th>
                    <th>Status</th>
                    @if (auth()->user()?->hasRole('admin'))
        <th>Actions</th>
        @endif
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
                            <x-status-label :value="$category->is_active ? 'active' : 'inactive'" />
                        </td>
                        @if (auth()->user()?->hasRole('admin'))
        <td>
                            <a href="{{ route('categories.edit', $category->id) }}">Edit</a>

                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                            </form>
                        </td>
        @endif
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
        </table></div>
        @if (auth()->user()?->hasRole('admin'))
        <a href="{{ route('categories.create') }}">Add category</a>
        @endif
        @if ($categories->isEmpty())
            <x-empty-state title="No categories found" />
        @endif
        {{ $categories->links() }}
    </div>
</x-site-layout>

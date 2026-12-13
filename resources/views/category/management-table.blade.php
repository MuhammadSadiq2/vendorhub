<x-management-table label="Category management">
    <thead>
        <tr><th scope="col">Name</th><th scope="col">Description</th><th scope="col">Slug</th><th scope="col">Status</th><th scope="col">Actions</th><th scope="col">Image</th></tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
            <tr>
                <th scope="row"><a href="{{ route('categories.show', $category) }}" class="text-indigo-700 hover:underline">{{ $category->name }}</a></th>
                <td>{{ $category->description }}</td>
                <td>{{ $category->slug }}</td>
                <td><x-status-label :value="$category->is_active ? 'active' : 'inactive'" /></td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="vh-row-action">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="vh-row-action text-rose-700" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                    </form>
                </td>
                <td><x-store-image :path="$category->image" class="h-12 w-12 rounded" /></td>
            </tr>
        @endforeach
    </tbody>
</x-management-table>

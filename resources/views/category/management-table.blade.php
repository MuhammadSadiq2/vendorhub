<div class="vh-existing overflow-x-auto rounded-xl border border-slate-200 bg-white">
    <table class="w-full">
        <thead>
            <tr><th>Name</th><th>Description</th><th>Slug</th><th>Status</th><th>Actions</th><th>Image</th></tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></td>
                    <td>{{ $category->description }}</td>
                    <td>{{ $category->slug }}</td>
                    <td><x-status-label :value="$category->is_active ? 'active' : 'inactive'" /></td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                        </form>
                    </td>
                    <td><x-store-image :path="$category->image" class="h-12 w-12 rounded" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
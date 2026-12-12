<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }}</title>
</head>
<body>
    <main>
        <a href="{{ route('categories.index') }}">Back to categories</a>

        <h1>{{ $category->name }}</h1>

        @if ($category->image && $category->image !== 'images/default-category.png')
            <img src="{{ asset('storage/' . $category->image) }}"
                 alt="{{ $category->name }}" style="max-width: min(100%, 20rem); height: auto;">
        @endif

        <dl>
            <dt>Description</dt>
            <dd>{{ filled($category->description) ? $category->description : 'No description provided.' }}</dd>

            <dt>Slug</dt>
            <dd>{{ $category->slug }}</dd>

            <dt>Status</dt>
            <dd>{{ $category->is_active ? 'Active' : 'Inactive' }}</dd>
        </dl>
    </main>
</body>
</html>
<div class="grid gap-5 sm:grid-cols-2">
    <x-form-field name="name" label="Product name" class="sm:col-span-2">
        <x-text-input id="name" name="name" :value="old('name', $product?->name)" maxlength="255" required class="w-full" />
    </x-form-field>
    <x-form-field name="description" label="Description" class="sm:col-span-2">
        <textarea id="description" name="description" rows="3" maxlength="255" class="vh-input w-full">{{ old('description', $product?->description) }}</textarea>
    </x-form-field>
    <x-form-field name="price" label="Price">
        <x-text-input id="price" name="price" type="number" min="0" step="any" :value="old('price', $product?->price)" required class="w-full" />
    </x-form-field>
    <x-form-field name="stock" label="Stock quantity">
        <x-text-input id="stock" name="stock" type="number" min="0" step="1" :value="old('stock', $product?->stock)" required class="w-full" />
    </x-form-field>
    <x-form-field name="category_id" label="Category" class="sm:col-span-2">
        <select id="category_id" name="category_id" required class="vh-input w-full">
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @if ($categories->isEmpty())
            <a href="{{ route('categories.create') }}" class="mt-2 inline-block text-sm font-semibold text-indigo-700 underline">Add a category first</a>
        @endif
    </x-form-field>
    <x-form-field name="image" label="Product image" hint="Optional. JPG or PNG, up to 2 MB." class="sm:col-span-2">
        <input id="image" type="file" name="image" accept="image/jpeg,image/png" class="vh-file">
        @if ($product?->image)
            <x-store-image :path="$product->image" class="mt-3 h-20 w-20 rounded-lg" />
        @endif
    </x-form-field>
</div>
@include('layouts.active-field', ['active' => $product?->is_active])
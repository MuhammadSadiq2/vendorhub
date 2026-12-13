<x-form-field name="name" label="Category name">
    <x-text-input id="name" name="name" :value="old('name', $category?->name)" maxlength="255" required class="w-full" />
</x-form-field>
<x-form-field name="description" label="Description">
    <textarea id="description" name="description" rows="3" maxlength="255" class="vh-input w-full">{{ old('description', $category?->description) }}</textarea>
</x-form-field>
<x-form-field name="image" label="Category image" hint="Optional. JPG or PNG, up to 2 MB.">
    <input id="image" type="file" name="image" accept="image/jpeg,image/png" class="vh-file">
    @if ($category?->image)
        <x-store-image :path="$category->image" class="mt-3 h-20 w-20 rounded-lg" />
    @endif
</x-form-field>
@include('layouts.active-field', ['active' => $category?->is_active])
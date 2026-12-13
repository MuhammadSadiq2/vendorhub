<x-site-layout title="Edit category" :admin="true">
    <a href="{{ route('categories.index') }}" class="vh-back">← All categories</a>
    <h1 class="vh-heading mb-6 mt-3">Edit category</h1>
    <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data" class="vh-surface max-w-2xl space-y-5 p-5 sm:p-7">
        @csrf
        @method('PUT')
        @include('category.fields', ['category' => $category])
        <div class="vh-form-actions">
            <x-primary-button>Save changes</x-primary-button>
            <a href="{{ route('categories.index') }}" class="vh-button vh-button-secondary">Cancel</a>
        </div>
    </form>
</x-site-layout>
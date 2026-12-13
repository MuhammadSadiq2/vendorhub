<x-site-layout title="Add category" :admin="true">
    <a href="{{ route('categories.index') }}" class="vh-back">← All categories</a>
    <h1 class="vh-heading mb-6 mt-3">Add category</h1>
    <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data" class="vh-surface max-w-2xl space-y-5 p-5 sm:p-7">
        @csrf
        @include('category.fields', ['category' => null])
        <div class="vh-form-actions">
            <x-primary-button>Create category</x-primary-button>
            <a href="{{ route('categories.index') }}" class="vh-button vh-button-secondary">Cancel</a>
        </div>
    </form>
</x-site-layout>
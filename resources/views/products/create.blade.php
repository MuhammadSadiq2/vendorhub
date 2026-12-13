<x-site-layout title="Add product" :admin="true">
    <a href="{{ route('products.index') }}" class="vh-back">← All products</a>
    <h1 class="vh-heading mb-6 mt-3">Add product</h1>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="vh-surface max-w-2xl space-y-5 p-5 sm:p-7">
        @csrf
        @include('products.fields', ['product' => null])
        <div class="vh-form-actions">
            <x-primary-button>Create product</x-primary-button>
            <a href="{{ route('products.index') }}" class="vh-button vh-button-secondary">Cancel</a>
        </div>
    </form>
</x-site-layout>
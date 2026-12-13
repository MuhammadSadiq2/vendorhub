<x-site-layout title="Edit product" :admin="true">
    <a href="{{ route('products.index') }}" class="vh-back">← All products</a>
    <h1 class="vh-heading mb-6 mt-3">Edit product</h1>
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="vh-surface max-w-2xl space-y-5 p-5 sm:p-7">
        @csrf
        @method('PUT')
        @include('products.fields', ['product' => $product])
        <div class="vh-form-actions">
            <x-primary-button>Save changes</x-primary-button>
            <a href="{{ route('products.index') }}" class="vh-button vh-button-secondary">Cancel</a>
        </div>
    </form>
</x-site-layout>
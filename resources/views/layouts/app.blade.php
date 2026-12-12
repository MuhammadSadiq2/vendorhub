<x-site-layout :admin="auth()->user()?->hasRole('admin') ?? false">
    @isset($header)
        <header class="mb-6">{{ $header }}</header>
    @endisset

    {{ $slot }}
</x-site-layout>

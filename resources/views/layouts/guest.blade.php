<x-site-layout>
    <section class="vh-surface mx-auto max-w-md border-t-4 border-t-indigo-600 p-6 sm:mt-6 sm:p-8">
        @isset($heading)
            <h1 class="mb-5 text-3xl font-extrabold tracking-tight">{{ $heading }}</h1>
        @endisset
        {{ $slot }}
    </section>
</x-site-layout>

@props(['title' => null, 'admin' => false])

@php($admin = $admin && auth()->user()?->hasRole('admin'))

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head', ['title' => $title])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <a href="#main-content" class="vh-skip">Skip to content</a>
    <div class="{{ $admin ? 'lg:grid lg:min-h-screen lg:grid-cols-[15rem_minmax(0,1fr)]' : '' }}">
        @include('layouts.navigation', ['admin' => $admin])

        <main id="main-content" tabindex="-1" class="vh-container py-8 sm:py-12">
            <x-flash-message />
            {{ $slot }}
        </main>
    </div>
</body>
</html>

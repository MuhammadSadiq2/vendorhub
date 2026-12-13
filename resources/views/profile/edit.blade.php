<x-site-layout title="Profile" :admin="true">
    <header class="mb-6">
        <h1 class="vh-heading">Profile</h1>
        <p class="mt-2 text-sm text-slate-600">Manage your contact details and password.</p>
    </header>

    <div class="max-w-2xl space-y-5">
        <div class="vh-surface p-5 sm:p-7">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="vh-surface p-5 sm:p-7">
            @include('profile.partials.update-password-form')
        </div>
        @unless (auth()->user()->hasRole('admin'))
            <div class="vh-surface border-rose-200 p-5 sm:p-7">
                @include('profile.partials.delete-user-form')
            </div>
        @endunless
    </div>
</x-site-layout>

<x-site-layout title="Edit user" :admin="true">
    <a href="{{ route('users.index') }}" class="vh-back">← All users</a>
    <h1 class="vh-heading mb-6 mt-3">Edit user</h1>
    <form method="POST" action="{{ route('users.update', $user) }}" class="vh-surface max-w-2xl space-y-5 p-5 sm:p-7">
        @csrf
        @method('PUT')
        <x-form-field name="name" label="Name">
            <x-text-input id="name" name="name" :value="old('name', $user->name)" required class="w-full" />
        </x-form-field>
        <x-form-field name="email" label="Email">
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required class="w-full" />
        </x-form-field>
        <x-form-field name="role" label="Role" :hint="$user->id === auth()->id() ? 'Your own admin role cannot be removed.' : null">
            <select id="role" name="role" class="vh-input w-full">
                <option value="admin" @selected($user->id === auth()->id() || old('role', $user->role) === 'admin')>Admin</option>
                <option value="user" @disabled($user->id === auth()->id()) @selected($user->id !== auth()->id() && old('role', $user->role) === 'user')>Customer</option>
            </select>
        </x-form-field>
        <div class="vh-form-actions">
            <x-primary-button>Save changes</x-primary-button>
            <a href="{{ route('users.index') }}" class="vh-button vh-button-secondary">Cancel</a>
        </div>
    </form>
</x-site-layout>
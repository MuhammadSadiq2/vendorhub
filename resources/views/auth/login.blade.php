<x-guest-layout>
    <x-slot name="heading">Sign in</x-slot>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <x-primary-button class="mt-6 w-full">{{ __('Log in') }}</x-primary-button>
    </form>

    <div class="mt-5 flex flex-wrap justify-between gap-x-4 gap-y-2 border-t border-slate-200 pt-5 text-sm">
        <a class="vh-back" href="{{ route('register') }}">{{ __('Create an account') }}</a>
        @if (Route::has('password.request'))
            <a class="vh-back" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
        @endif
    </div>
</x-guest-layout>

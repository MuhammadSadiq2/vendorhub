@if (session('error'))
    <p role="alert" class="vh-alert border-rose-200 bg-rose-50 text-rose-900">{{ session('error') }}</p>
@endif

@if (session('success'))
    <p role="status" class="vh-alert border-emerald-200 bg-emerald-50 text-emerald-900">{{ session('success') }}</p>
@endif

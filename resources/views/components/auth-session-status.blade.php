@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'vh-alert border-emerald-200 bg-emerald-50 font-medium text-emerald-900']) }}>
        {{ $status }}
    </div>
@endif

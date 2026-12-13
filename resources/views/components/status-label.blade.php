@props(['value'])

@php
    $colors = match ($value) {
        'active', 'delivered', 'in stock' => 'bg-emerald-50 text-emerald-800',
        'confirmed' => 'bg-indigo-50 text-indigo-800',
        'pending' => 'bg-amber-50 text-amber-900',
        'cancelled', 'out of stock', 'unavailable' => 'bg-rose-50 text-rose-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $colors }}">{{ ucfirst($value) }}</span>

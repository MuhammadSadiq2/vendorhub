@props(['name', 'label', 'bag' => 'default', 'hint' => null])
@php($messages = $errors->getBag($bag)->get($name))

<div {{ $attributes }}>
    <x-input-label :for="$name" :value="$label" class="mb-1.5" />
    {{ $slot }}
    @if ($hint)
        <p class="mt-1.5 text-sm text-slate-500">{{ $hint }}</p>
    @endif
    <x-input-error :messages="$messages" class="mt-1.5" />
</div>
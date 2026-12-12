<button {{ $attributes->merge(['type' => 'button', 'class' => 'vh-button vh-button-secondary']) }}>
    {{ $slot }}
</button>

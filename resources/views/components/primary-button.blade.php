<button {{ $attributes->merge(['type' => 'submit', 'class' => 'vh-button vh-button-primary']) }}>
    {{ $slot }}
</button>

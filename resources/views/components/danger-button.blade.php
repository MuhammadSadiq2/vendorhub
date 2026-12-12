<button {{ $attributes->merge(['type' => 'submit', 'class' => 'vh-button vh-button-danger']) }}>
    {{ $slot }}
</button>

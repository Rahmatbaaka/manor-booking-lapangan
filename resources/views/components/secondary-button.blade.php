<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-brutal-outline text-xs disabled:opacity-40']) }}>
    {{ $slot }}
</button>

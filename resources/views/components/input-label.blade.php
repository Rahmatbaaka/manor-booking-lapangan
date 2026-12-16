@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-black uppercase tracking-wider text-black dark:text-zinc-200']) }}>
    {{ $value ?? $slot }}
</label>

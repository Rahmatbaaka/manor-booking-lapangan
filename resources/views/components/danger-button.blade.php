<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 bg-red-400 hover:bg-red-500 text-black font-extrabold uppercase tracking-wide text-xs border-2 border-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none px-4 py-2 transition-all']) }}>
    {{ $slot }}
</button>

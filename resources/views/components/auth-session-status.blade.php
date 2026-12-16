@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'border-2 border-black bg-emerald-300 text-black px-4 py-3 text-sm font-bold shadow-brutal_sm']) }}>
        {{ $status }}
    </div>
@endif

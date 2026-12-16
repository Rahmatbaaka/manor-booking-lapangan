@if (session('success'))
    <div class="mb-6 border-2 border-black bg-emerald-300 text-black px-4 py-3 shadow-brutal flex items-start justify-between gap-3">
        <div class="font-bold text-sm">
            <span class="uppercase font-black tracking-wider mr-1">[BERHASIL]</span>
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 border-2 border-black bg-red-400 text-black px-4 py-3 shadow-brutal flex items-start justify-between gap-3">
        <div class="font-bold text-sm">
            <span class="uppercase font-black tracking-wider mr-1">[PERHATIAN]</span>
            {{ session('error') }}
        </div>
    </div>
@endif

@if (session('status'))
    <div class="mb-6 border-2 border-black bg-brutal_yellow text-black px-4 py-3 shadow-brutal flex items-start justify-between gap-3">
        <div class="font-bold text-sm">
            {{ session('status') }}
        </div>
    </div>
@endif

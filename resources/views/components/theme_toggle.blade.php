<button
    type="button"
    x-data="{
        is_dark: document.documentElement.classList.contains('dark'),
        toggle_theme() {
            this.is_dark = !this.is_dark;
            document.documentElement.classList.toggle('dark', this.is_dark);
            localStorage.setItem('theme', this.is_dark ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('manor-theme-changed', { detail: { is_dark: this.is_dark } }));
        }
    }"
    @manor-theme-changed.window="is_dark = $event.detail.is_dark"
    @click="toggle_theme()"
    :aria-label="is_dark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'"
    :title="is_dark ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode'"
    class="inline-flex h-10 w-10 items-center justify-center border-2 border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark text-black dark:text-brutal_yellow shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000] hover:bg-brutal_tint dark:hover:bg-zinc-800 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all"
>
    {{-- Ikon Matahari (ditampilkan saat Dark Mode aktif untuk beralih ke Light Mode) --}}
    <svg x-show="is_dark" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
    </svg>

    {{-- Ikon Bulan (ditampilkan saat Light Mode aktif untuk beralih ke Dark Mode) --}}
    <svg x-show="!is_dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
    </svg>
</button>

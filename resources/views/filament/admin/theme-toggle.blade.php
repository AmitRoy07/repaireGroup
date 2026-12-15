<button
    type="button"
    x-data
    x-on:click="$dispatch('theme-changed', $store.theme === 'dark' ? 'light' : 'dark')"
    x-bind:aria-label="$store.theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
    x-bind:title="$store.theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
    class="fi-icon-btn relative inline-flex items-center justify-center rounded-lg p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/10"
>
    <span x-show="$store.theme !== 'dark'">@svg('heroicon-o-moon', 'h-5 w-5')</span>
    <span x-show="$store.theme === 'dark'" x-cloak>@svg('heroicon-o-sun', 'h-5 w-5')</span>
</button>

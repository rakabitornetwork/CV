<button type="button" x-data="{ dark: document.documentElement.classList.contains('dark') }"
        @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light')"
        {{ $attributes->merge(['class' => 'inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800']) }}
        aria-label="Ganti tema">
    <x-icon name="moon" class="h-4 w-4" x-show="!dark" />
    <x-icon name="sun" class="h-4 w-4" x-show="dark" x-cloak />
</button>

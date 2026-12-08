@props(['title', 'createRoute' => null, 'createLabel' => 'Tambah'])

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
    @if ($createRoute)
        <a href="{{ $createRoute }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            <x-icon name="plus" class="h-4 w-4" /> {{ $createLabel }}
        </a>
    @endif
</div>

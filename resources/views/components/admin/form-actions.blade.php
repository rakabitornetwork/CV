@props(['cancel'])

<div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
    <a href="{{ $cancel }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Batal</a>
    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Simpan</button>
</div>

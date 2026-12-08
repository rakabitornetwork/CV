@props(['action', 'confirm' => 'Yakin ingin menghapus data ini?', 'label' => 'Hapus'])

<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirm))" class="inline">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'rounded-lg px-3 py-1.5 text-sm font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10']) }}>{{ $label }}</button>
</form>

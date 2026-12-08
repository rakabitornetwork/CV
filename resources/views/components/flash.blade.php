@foreach (['success' => 'bg-emerald-600', 'error' => 'bg-rose-600'] as $type => $color)
    @if (session($type))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition.opacity.duration.300ms
             class="fixed top-4 right-4 z-[60] flex items-center gap-3 rounded-xl {{ $color }} px-4 py-3 text-sm font-medium text-white shadow-lg print:hidden" role="status">
            <span>{{ session($type) }}</span>
            <button type="button" @click="show = false" class="opacity-80 hover:opacity-100" aria-label="Tutup"><x-icon name="x" class="h-4 w-4" /></button>
        </div>
    @endif
@endforeach

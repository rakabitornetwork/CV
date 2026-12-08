@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-header title="Dashboard" />

    @if ($unreadMessagesCount > 0)
        <a href="{{ route('admin.messages.index') }}" class="mb-6 flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 hover:bg-amber-100 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            <x-icon name="bell-ring" class="h-5 w-5" />
            Anda memiliki <strong>{{ $unreadMessagesCount }}</strong> pesan baru yang belum dibaca.
        </a>
    @endif

    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-5">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="group relative isolate overflow-hidden rounded-2xl bg-gradient-to-br {{ $stat['gradient'] }} p-5 last:col-span-2 md:last:col-span-1 text-white shadow-lg ring-1 ring-white/10 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl">
                {{-- Tilted watermark icon (white silhouette) in the bottom-right corner. --}}
                <x-icon :name="$stat['icon']" class="pointer-events-none absolute -right-5 -bottom-6 -z-10 h-28 w-28 -rotate-12 opacity-20 brightness-0 invert transition duration-500 group-hover:-rotate-[20deg] group-hover:scale-110 group-hover:opacity-30" />
                <div class="pointer-events-none absolute -top-10 -left-10 -z-10 h-28 w-28 rounded-full bg-white/10 blur-2xl"></div>
                <div class="flex items-center gap-2 text-sm font-medium text-white/85">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20 ring-1 ring-white/25 backdrop-blur-sm"><x-icon :name="$stat['icon']" class="h-5 w-5" /></span>
                    {{ $stat['label'] }}
                </div>
                <div class="mt-4 text-4xl font-extrabold tracking-tight drop-shadow-sm">{{ $stat['count'] }}</div>
                <div class="mt-1 flex items-center gap-1 text-xs font-medium text-white/75 transition group-hover:text-white">
                    Kelola <x-icon name="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" />
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="font-semibold text-slate-900 dark:text-white">Pesan Terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($latestMessages as $message)
                <li>
                    <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                        <span class="h-2 w-2 shrink-0 rounded-full {{ $message->is_read ? 'bg-slate-300 dark:bg-slate-600' : 'bg-rose-500' }}"></span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm {{ $message->is_read ? '' : 'font-semibold' }}">{{ $message->name }} — {{ $message->subject ?: 'Tanpa subjek' }}</div>
                            <div class="truncate text-xs text-slate-500">{{ Str::limit($message->body, 90) }}</div>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ $message->created_at->diffForHumans() }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-6 text-center text-sm text-slate-500">Belum ada pesan.</li>
            @endforelse
        </ul>
    </div>
@endsection

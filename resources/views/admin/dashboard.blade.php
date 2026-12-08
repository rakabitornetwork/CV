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
            <a href="{{ route($stat['route']) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/50">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $stat['count'] }}</div>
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

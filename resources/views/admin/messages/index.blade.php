@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <x-admin.page-header title="Kotak Masuk Pesan" />

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <ul class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($messages as $message)
                <li class="flex items-center gap-3 px-5 py-3 {{ $message->is_read ? '' : 'bg-indigo-50/50 dark:bg-indigo-500/5' }}">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $message->is_read ? 'bg-slate-300 dark:bg-slate-600' : 'bg-rose-500' }}" title="{{ $message->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}"></span>
                    <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0 flex-1">
                        <div class="flex items-baseline gap-2">
                            <span class="truncate text-sm {{ $message->is_read ? 'text-slate-700 dark:text-slate-300' : 'font-bold text-slate-900 dark:text-white' }}">{{ $message->name }}</span>
                            <span class="truncate text-xs text-slate-500">{{ $message->contact }}</span>
                        </div>
                        <div class="truncate text-sm text-slate-600 dark:text-slate-400"><span class="font-medium">{{ $message->subject ?: 'Tanpa subjek' }}</span> — {{ Str::limit($message->body, 80) }}</div>
                    </a>
                    <span class="hidden shrink-0 text-xs text-slate-400 sm:block">{{ $message->created_at->translatedFormat('d M Y H:i') }}</span>
                    <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-lg px-2 py-1 text-xs font-medium text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">{{ $message->is_read ? 'Tandai belum dibaca' : 'Tandai dibaca' }}</button>
                    </form>
                    <x-admin.delete-button :action="route('admin.messages.destroy', $message)" confirm="Hapus pesan ini?" />
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">Kotak masuk kosong.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-indigo-600"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke kotak masuk</a>

    <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <header class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-4 dark:border-slate-800">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $message->subject ?: 'Tanpa subjek' }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Dari <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $message->name }}</span> · {{ $message->contact }}
                    · {{ $message->created_at->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
            <div class="flex items-center gap-1">
                @if (filter_var($message->contact, FILTER_VALIDATE_EMAIL))
                    <a href="mailto:{{ $message->contact }}?subject={{ rawurlencode('Re: '.($message->subject ?? '')) }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-500">Balas via Email</a>
                @endif
                <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Tandai belum dibaca</button>
                </form>
                <x-admin.delete-button :action="route('admin.messages.destroy', $message)" confirm="Hapus pesan ini?" />
            </div>
        </header>
        <div class="mt-4 whitespace-pre-line text-slate-700 dark:text-slate-300">{{ $message->body }}</div>
    </article>
@endsection

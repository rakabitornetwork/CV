@extends('layouts.admin')

@section('title', 'Portofolio')

@section('content')
    <x-admin.page-header title="Proyek & Portofolio" :create-route="route('admin.portfolios.create')" />

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Urutan</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($portfolios as $portfolio)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($portfolio->imageUrl())
                                <img src="{{ $portfolio->imageUrl() }}" alt="" class="h-12 w-16 rounded-md object-cover">
                            @else
                                <div class="flex h-12 w-16 items-center justify-center rounded-md bg-slate-100 text-xs text-slate-400 dark:bg-slate-800">—</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900 dark:text-white">
                                {{ $portfolio->title }}
                                @if ($portfolio->is_featured)<span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">Unggulan</span>@endif
                            </div>
                            <div class="text-xs text-slate-500">{{ implode(', ', $portfolio->technologies ?? []) }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $portfolio->category }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $portfolio->sort_order }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Edit</a>
                            <x-admin.delete-button :action="route('admin.portfolios.destroy', $portfolio)" confirm="Hapus portofolio beserta gambarnya?" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data portofolio.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

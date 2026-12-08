@extends('layouts.admin')

@section('title', 'Sertifikasi')

@section('content')
    <x-admin.page-header title="Sertifikasi & Penghargaan" :create-route="route('admin.certifications.create')" />

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama Sertifikat</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Penerbit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($certifications as $certification)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $certification->sort_order }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $certification->name }}</td>
                        <td class="px-4 py-3">{{ $certification->issuer }}</td>
                        <td class="px-4 py-3">{{ $certification->year ?? '—' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.certifications.edit', $certification) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Edit</a>
                            <x-admin.delete-button :action="route('admin.certifications.destroy', $certification)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data sertifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

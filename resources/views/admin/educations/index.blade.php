@extends('layouts.admin')

@section('title', 'Pendidikan')

@section('content')
    <x-admin.page-header title="Riwayat Pendidikan" :create-route="route('admin.educations.create')" />

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Institusi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Gelar / Jurusan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($educations as $education)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $education->sort_order }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $education->institution }}</td>
                        <td class="px-4 py-3">{{ $education->degree }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $education->start_year }} — {{ $education->end_year ?? 'Sekarang' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.educations.edit', $education) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Edit</a>
                            <x-admin.delete-button :action="route('admin.educations.destroy', $education)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data pendidikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

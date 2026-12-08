@extends('layouts.admin')

@section('title', 'Keahlian')

@section('content')
    <x-admin.page-header title="Keahlian / Tech Stack" :create-route="route('admin.skills.create')" />

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keahlian</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kemahiran</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($skills as $skill)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $skill->sort_order }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $skill->name }}</td>
                        <td class="px-4 py-3">{{ $skill->category }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-24 rounded-full bg-slate-200 dark:bg-slate-700"><div class="h-2 rounded-full bg-indigo-500" style="width: {{ $skill->proficiency }}%"></div></div>
                                <span class="text-xs text-slate-500">{{ $skill->proficiency }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.skills.edit', $skill) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Edit</a>
                            <x-admin.delete-button :action="route('admin.skills.destroy', $skill)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data keahlian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

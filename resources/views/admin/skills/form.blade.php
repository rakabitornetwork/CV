@extends('layouts.admin')

@section('title', $skill->exists ? 'Edit Keahlian' : 'Tambah Keahlian')

@section('content')
    <x-admin.page-header :title="$skill->exists ? 'Edit Keahlian' : 'Tambah Keahlian'" />


    <form method="POST" action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}"
          x-data="{ level: {{ (int) old('proficiency', $skill->proficiency ?? 80) }} }" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if ($skill->exists) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="name" label="Nama Keahlian" :value="$skill->name" required />
            <x-admin.field name="category" label="Kategori" :value="$skill->category" list="skill-categories" required
                           hint="Contoh: Networking & Infrastructure, Backend & Web Development, Tools & DevOps" />
            <datalist id="skill-categories">
                @foreach ($categories as $category)
                    <option value="{{ $category }}">
                @endforeach
            </datalist>
        </div>

        <div>
            <label for="proficiency" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                Tingkat Kemahiran: <span class="font-bold text-indigo-600" x-text="level + '%'"></span>
            </label>
            <input id="proficiency" type="range" name="proficiency" min="1" max="100" x-model="level" class="mt-2 w-full accent-indigo-600">
            @error('proficiency') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>

        <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$skill->sort_order ?? 0" required class="md:w-1/2" />

        <x-admin.form-actions :cancel="route('admin.skills.index')" />
    </form>
@endsection

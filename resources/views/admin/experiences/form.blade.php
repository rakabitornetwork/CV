@extends('layouts.admin')

@section('title', $experience->exists ? 'Edit Pengalaman' : 'Tambah Pengalaman')

@section('content')
    <x-admin.page-header :title="$experience->exists ? 'Edit Pengalaman' : 'Tambah Pengalaman'" />

    <form method="POST" enctype="multipart/form-data"
          action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}"
          x-data="{ current: @js((bool) old('is_current', $experience->is_current)) }" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if ($experience->exists) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="position" label="Posisi / Jabatan" :value="$experience->position" required />
            <x-admin.field name="company" label="Nama Perusahaan" :value="$experience->company" required />
            <x-admin.field name="location" label="Lokasi" :value="$experience->location" />
            <x-admin.field name="employment_type" label="Tipe Pekerjaan" type="select" required>
                @foreach (App\Models\Experience::EMPLOYMENT_TYPES as $type)
                    <option value="{{ $type }}" @selected(old('employment_type', $experience->employment_type) === $type)>{{ $type }}</option>
                @endforeach
            </x-admin.field>
            <x-admin.field name="start_date" label="Tanggal Mulai" type="date" :value="$experience->start_date?->format('Y-m-d')" required />
            <div>
                <div x-show="!current">
                    <x-admin.field name="end_date" label="Tanggal Selesai" type="date" :value="$experience->end_date?->format('Y-m-d')" />
                </div>
                <label class="mt-2 flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="is_current" value="1" x-model="current" class="rounded border-slate-300 text-indigo-600">
                    Masih bekerja di sini
                </label>
            </div>
        </div>

        <x-admin.field name="description" label="Deskripsi Tanggung Jawab / Pencapaian" type="textarea" rows="6" :value="$experience->description"
                       hint="Tulis satu poin per baris — setiap baris akan tampil sebagai bullet point." />

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.image-field name="logo" :crop-ratio="1" crop-ratio-label="1:1" :crop-max-width="400" :crop-max-height="400" label="Logo Perusahaan" :current="$experience->logo ? Storage::url($experience->logo) : null" />
            <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$experience->sort_order ?? 0" required />
        </div>

        <x-admin.form-actions :cancel="route('admin.experiences.index')" />
    </form>
@endsection

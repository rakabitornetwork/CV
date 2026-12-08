@extends('layouts.admin')

@section('title', $education->exists ? 'Edit Pendidikan' : 'Tambah Pendidikan')

@section('content')
    <x-admin.page-header :title="$education->exists ? 'Edit Pendidikan' : 'Tambah Pendidikan'" />

    <form method="POST" enctype="multipart/form-data"
          action="{{ $education->exists ? route('admin.educations.update', $education) : route('admin.educations.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if ($education->exists) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="institution" label="Nama Institusi / Universitas" :value="$education->institution" required />
            <x-admin.field name="degree" label="Gelar / Jurusan" :value="$education->degree" required />
            <x-admin.field name="start_year" label="Tahun Mulai" type="number" min="1950" max="2100" :value="$education->start_year" required />
            <x-admin.field name="end_year" label="Tahun Lulus" type="number" min="1950" max="2100" :value="$education->end_year" hint="Kosongkan jika masih berjalan." />
        </div>

        <x-admin.field name="description" label="Deskripsi / IPK" type="textarea" rows="3" :value="$education->description" />

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.image-field name="logo" :crop-ratio="1" crop-ratio-label="1:1" :crop-max-width="400" :crop-max-height="400" label="Logo Instansi" :current="$education->logo ? Storage::url($education->logo) : null" />
            <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$education->sort_order ?? 0" required />
        </div>

        <x-admin.form-actions :cancel="route('admin.educations.index')" />
    </form>
@endsection

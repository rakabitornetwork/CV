@extends('layouts.admin')

@section('title', $certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')

@section('content')
    <x-admin.page-header :title="$certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi'" />

    <form method="POST" action="{{ $certification->exists ? route('admin.certifications.update', $certification) : route('admin.certifications.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if ($certification->exists) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="name" label="Nama Sertifikat / Lisensi" :value="$certification->name" required class="md:col-span-2" />
            <x-admin.field name="issuer" label="Penerbit" :value="$certification->issuer" required />
            <x-admin.field name="year" label="Tahun Terbit" type="number" min="1950" max="2100" :value="$certification->year" />
            <x-admin.field name="credential_id" label="ID Kredensial" :value="$certification->credential_id" />
            <x-admin.field name="credential_url" label="URL Verifikasi" type="url" :value="$certification->credential_url" placeholder="https://" />
            <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$certification->sort_order ?? 0" required />
        </div>

        <x-admin.form-actions :cancel="route('admin.certifications.index')" />
    </form>
@endsection

@extends('layouts.admin')

@section('title', $portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio')

@section('content')
    <x-admin.page-header :title="$portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio'" />


    <form method="POST" enctype="multipart/form-data"
          action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @if ($portfolio->exists) @method('PUT') @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="title" label="Judul Proyek" :value="$portfolio->title" required />
            <x-admin.field name="slug" label="Slug" :value="$portfolio->slug" hint="Kosongkan untuk dibuat otomatis dari judul." />
            <x-admin.field name="category" label="Kategori Proyek" :value="$portfolio->category" list="portfolio-categories" required />
            <datalist id="portfolio-categories">
                @foreach ($categories as $category)
                    <option value="{{ $category }}">
                @endforeach
            </datalist>
            <x-admin.field name="technologies" label="Teknologi" :value="implode(', ', $portfolio->technologies ?? [])" hint="Pisahkan dengan koma, contoh: Laravel, MySQL, MikroTik" />
        </div>

        <x-admin.field name="summary" label="Ringkasan Singkat" type="textarea" rows="2" :value="$portfolio->summary" />
        <x-admin.field name="description" label="Deskripsi Detail" type="textarea" rows="6" :value="$portfolio->description" />

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="demo_url" label="URL Demo / Live" type="url" :value="$portfolio->demo_url" placeholder="https://" />
            <x-admin.field name="repository_url" label="URL Repository" type="url" :value="$portfolio->repository_url" placeholder="https://" />
            <x-admin.image-field name="image" label="Gambar Thumbnail" preview-size="h-24 w-40" :current="$portfolio->imageUrl()" :crop-ratio="16 / 9" crop-ratio-label="16:9" :crop-max-width="1600" :crop-max-height="900" hint="JPG, PNG, atau WEBP. Maks 2 MB. Gambar lama otomatis dihapus saat diganti." />
            <div class="space-y-5">
                <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$portfolio->sort_order ?? 0" required />
                <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured)) class="rounded border-slate-300 text-indigo-600">
                    Tandai sebagai proyek unggulan
                </label>
            </div>
        </div>

        <x-admin.form-actions :cancel="route('admin.portfolios.index')" />
    </form>
@endsection

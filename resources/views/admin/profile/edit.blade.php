@extends('layouts.admin')

@section('title', 'Profil & Akun')

@section('content')
    <x-admin.page-header title="Profil & Akun" />

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Biodata</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="full_name" label="Nama Lengkap" :value="$profile->full_name" required />
            <x-admin.field name="headline" label="Gelar / Headline Profesional" :value="$profile->headline" />
            <x-admin.field name="email" label="Email Publik" type="email" :value="$profile->email" />
            <x-admin.field name="phone" label="Telepon / WhatsApp" :value="$profile->phone" />
            <x-admin.field name="location" label="Lokasi / Domisili" :value="$profile->location" />
            <x-admin.field name="availability_status" label="Status Ketersediaan" :value="$profile->availability_status" list="availability-options"
                           hint="Kosongkan untuk menyembunyikan badge status." />
            <datalist id="availability-options">
                <option value="Open to Work">
                <option value="Available for Freelance">
                <option value="Not Available">
            </datalist>
        </div>
        <x-admin.field name="bio" label="Ringkasan Singkat (Bio)" type="textarea" rows="5" :value="$profile->bio" />

        <h2 class="border-t border-slate-200 pt-5 text-lg font-semibold text-slate-900 dark:border-slate-800 dark:text-white">Media</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.image-field name="logo" label="Logo Website" preview-size="h-20 w-20" :current="$profile->logoUrl()"
                                 :crop-ratio="1" crop-ratio-label="1:1" :crop-max-width="512" :crop-max-height="512"
                                 hint="Tampil di header, layar intro, panel admin, dan ikon tab browser. Kosongkan untuk memakai inisial nama.">
                @if ($profile->logo)
                    <label class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                        <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300"> Hapus logo (kembali ke inisial)
                    </label>
                @endif
            </x-admin.image-field>
            <x-admin.image-field name="avatar" label="Foto Profil" preview-size="h-24 w-[4.8rem]" :current="$profile->avatar ? Storage::url($profile->avatar) : null"
                                 :crop-ratio="0.8" crop-ratio-label="4:5 (potret)" :crop-max-width="900" :crop-max-height="1125">
                @if ($profile->avatar)
                    <label class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                        <input type="checkbox" name="remove_avatar" value="1" class="rounded border-slate-300"> Hapus foto saat ini
                    </label>
                @endif
            </x-admin.image-field>
            <x-admin.image-field name="hero_image" label="Gambar Latar Hero (Halaman Depan)" preview-size="h-24 w-40" :current="$profile->hero_image ? Storage::url($profile->hero_image) : null"
                                 :crop-ratio="16 / 9" crop-ratio-label="16:9" :crop-max-width="2400" :crop-max-height="1350"
                                 hint="Gambar lanskap, disarankan minimal 1920×1080 px. JPG, PNG, atau WEBP. Maks 4 MB.">
                @if ($profile->hero_image)
                    <label class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                        <input type="checkbox" name="remove_hero_image" value="1" class="rounded border-slate-300"> Hapus gambar latar (kembali ke latar polos)
                    </label>
                @endif
            </x-admin.image-field>
            <div>
                <label for="cv_file" class="block text-sm font-medium text-slate-700 dark:text-slate-300">File CV (PDF)</label>
                @if ($profile->cv_file)
                    <div class="mt-2 flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">
                        <x-icon name="file-text" class="h-5 w-5" />
                        <a href="{{ Storage::url($profile->cv_file) }}" target="_blank" class="flex-1 truncate text-indigo-600 hover:underline">{{ basename($profile->cv_file) }}</a>
                        <button type="submit" form="delete-cv" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                    </div>
                @endif
                <input id="cv_file" name="cv_file" type="file" accept="application/pdf"
                       class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:text-slate-400 dark:file:bg-indigo-500/10 dark:file:text-indigo-300">
                <p class="mt-1 text-xs text-slate-500">PDF, maks 5 MB. Jika ada, tombol unduh CV di halaman depan akan memakai file ini.</p>
                @error('cv_file') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <h2 class="border-t border-slate-200 pt-5 text-lg font-semibold text-slate-900 dark:border-slate-800 dark:text-white">Media Sosial</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="github_url" label="GitHub" type="url" :value="$profile->github_url" placeholder="https://github.com/username" />
            <x-admin.field name="linkedin_url" label="LinkedIn" type="url" :value="$profile->linkedin_url" placeholder="https://linkedin.com/in/username" />
            <x-admin.field name="website_url" label="Website" type="url" :value="$profile->website_url" placeholder="https://" />
            <x-admin.field name="instagram_url" label="Instagram" type="url" :value="$profile->instagram_url" placeholder="https://instagram.com/username" />
            <x-admin.field name="twitter_url" label="X / Twitter" type="url" :value="$profile->twitter_url" placeholder="https://x.com/username" />
        </div>

        <x-admin.form-actions :cancel="route('admin.dashboard')" />
    </form>

    <form id="delete-cv" method="POST" action="{{ route('admin.profile.cv.destroy') }}" onsubmit="return confirm('Hapus file CV?')" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <form method="POST" action="{{ route('admin.profile.password') }}" class="mt-8 space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Ganti Password Admin</h2>
        <div class="grid gap-5 md:grid-cols-3">
            <x-admin.field name="current_password" label="Password Saat Ini" type="password" required autocomplete="current-password" />
            <x-admin.field name="password" label="Password Baru" type="password" required autocomplete="new-password" hint="Minimal 8 karakter." />
            <x-admin.field name="password_confirmation" label="Konfirmasi Password Baru" type="password" required autocomplete="new-password" />
        </div>
        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">Ganti Password</button>
        </div>
    </form>
@endsection

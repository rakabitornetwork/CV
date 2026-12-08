<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
    <title>Login Admin</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-slate-100 p-4 font-sans antialiased dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950">
    <x-flash />
    <x-theme-toggle class="fixed top-4 right-4" />

    <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-8 shadow-xl dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 text-center">
            <x-brand-logo :profile="$siteProfile" class="mx-auto h-16 w-16 rounded-2xl text-lg shadow-lg" />
            <h1 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">Masuk Admin CMS</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola konten CV & portofolio Anda</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <x-admin.field name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-admin.field name="password" label="Password" type="password" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600"> Ingat saya
            </label>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="mt-6 block text-center text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke website</a>
    </div>
</body>
</html>

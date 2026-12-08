<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
    <title>@yield('title', 'Dashboard') · Admin CMS</title>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-200" x-data="{ sidebar: false }">
    @php
        $menu = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.profile.edit', 'match' => 'admin.profile.*', 'icon' => 'user-round', 'label' => 'Profil & Akun'],
            ['route' => 'admin.experiences.index', 'match' => 'admin.experiences.*', 'icon' => 'briefcase', 'label' => 'Pengalaman'],
            ['route' => 'admin.educations.index', 'match' => 'admin.educations.*', 'icon' => 'graduation-cap', 'label' => 'Pendidikan'],
            ['route' => 'admin.skills.index', 'match' => 'admin.skills.*', 'icon' => 'gauge', 'label' => 'Keahlian'],
            ['route' => 'admin.portfolios.index', 'match' => 'admin.portfolios.*', 'icon' => 'folder-kanban', 'label' => 'Portofolio'],
            ['route' => 'admin.certifications.index', 'match' => 'admin.certifications.*', 'icon' => 'award', 'label' => 'Sertifikasi'],
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'inbox', 'label' => 'Pesan Masuk'],
        ];
    @endphp

    <x-flash />

    <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex h-16 items-center gap-2 border-b border-slate-200 px-6 dark:border-slate-800">
            <x-brand-logo :profile="$siteProfile" class="h-9 w-9 rounded-xl text-sm" />
            <span class="font-bold text-slate-900 dark:text-white">Admin CMS</span>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto p-4">
            @foreach ($menu as $item)
                @php($active = request()->routeIs($item['match']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}">
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if ($item['route'] === 'admin.messages.index' && $unreadMessagesCount > 0)
                        <span class="rounded-full bg-rose-500 px-2 py-0.5 text-xs font-semibold text-white">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">
            <a href="{{ route('home') }}" target="_blank" class="mb-2 flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                <x-icon name="globe" class="h-5 w-5" /> Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                    <x-icon name="log-out" class="h-5 w-5" /> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/80 px-4 backdrop-blur sm:px-6 dark:border-slate-800 dark:bg-slate-900/80">
            <button type="button" @click="sidebar = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Buka menu">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
            <div class="hidden text-sm text-slate-500 lg:block dark:text-slate-400">Halo, <span class="font-semibold text-slate-800 dark:text-slate-200">{{ auth()->user()->name }}</span></div>
            <x-theme-toggle />
        </header>

        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

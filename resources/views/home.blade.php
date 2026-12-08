<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('layouts.head')
    <title>{{ $profile->full_name }}{{ $profile->headline ? ' — '.$profile->headline : '' }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags((string) $profile->bio), 155) }}">
    <meta property="og:title" content="{{ $profile->full_name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags((string) $profile->bio), 155) }}">
    @if ($profile->avatar)
        <meta property="og:image" content="{{ asset(Storage::url($profile->avatar)) }}">
    @endif
    <style>
        @media print {
            @page { size: A4; margin: 14mm; }
            html, body { background: #fff !important; color: #111 !important; font-size: 11pt; }
            html.dark { color-scheme: light; }
            .no-print { display: none !important; }
            .print-break-avoid { break-inside: avoid; }
            section { padding-top: 0 !important; padding-bottom: 12pt !important; }
            .print-plain { box-shadow: none !important; border-color: #ddd !important; background: #fff !important; color: #111 !important; }
            a { color: inherit !important; text-decoration: none !important; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .hero-has-image { min-height: 0 !important; background: #fff !important; }
            .hero-has-image, .hero-has-image * { color: #111 !important; }
            .hero-has-image h1 + p { color: #4338ca !important; }
        }
    </style>
    <script>
        {{-- Decide before first paint whether to play the intro, so content never flashes. --}}
        (() => {
            const root = document.documentElement;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }
            root.classList.add('intro');
            try {
                if (!sessionStorage.getItem('intro-seen')) {
                    root.classList.add('intro-splash');
                }
            } catch (e) {}
        })();
    </script>
    <style>
        @keyframes intro-rise { from { opacity: 0; transform: translateY(28px); filter: blur(8px); } to { opacity: 1; transform: none; filter: none; } }
        @keyframes intro-pop { from { opacity: 0; transform: scale(.85) rotate(-3deg); } to { opacity: 1; transform: none; } }
        @keyframes intro-drop { from { opacity: 0; transform: translateY(-100%); } to { opacity: 1; transform: none; } }
        @keyframes intro-ken-burns { from { transform: scale(1.25); } to { transform: scale(1.05); } }
        @keyframes intro-float { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -20px); } }
        /* 5s cycle: sweep for the first 48% (2.4s), then rest off-text until the next sweep. */
        @keyframes intro-shine { 0% { background-position: 100% 0; } 48%, 100% { background-position: 0% 0; } }
        @keyframes splash-logo { 0% { opacity: 0; transform: scale(.4) rotate(-12deg); } 60% { opacity: 1; transform: scale(1.08) rotate(2deg); } 100% { opacity: 1; transform: none; } }
        /* Reveal with clip-path + blur only: no letter-spacing change, so the name never reflows or jumps to two lines mid-animation. */
        @keyframes splash-text { from { opacity: 0; clip-path: inset(0 100% 0 0); filter: blur(10px); transform: translateY(6px); } to { opacity: 1; clip-path: inset(0 0 0 0); filter: none; transform: none; } }
        @keyframes splash-bar { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes splash-leave { to { clip-path: inset(0 0 100% 0); } }
        @keyframes splash-glow { 0%, 100% { filter: drop-shadow(0 0 0 rgba(129, 140, 248, 0)); } 50% { filter: drop-shadow(0 0 24px rgba(129, 140, 248, .75)); } }

        #intro-splash { display: none; }
        html.intro-splash #intro-splash { display: flex; }
        html.intro-splash body { overflow: hidden; }
        /* Reserve the scrollbar's space while the splash locks scrolling, so the page does not shift sideways when it unlocks (desktop). */
        html.intro-splash { scrollbar-gutter: stable; }
        html.intro-splash.intro-done body { overflow: auto; }
        #intro-splash.is-leaving { animation: splash-leave 1s cubic-bezier(.77, 0, .18, 1) forwards; }
        /* Shared-element exit: the splash backdrop fades while the photo and name fly to their places in the hero. */
        @keyframes splash-fade { to { opacity: 0; } }
        #intro-splash.is-flying { animation: splash-fade .9s cubic-bezier(.4, 0, .2, 1) forwards; }
        #intro-splash.is-flying .splash-headline, #intro-splash.is-flying .splash-track { animation: splash-fade .35s ease-out forwards; }
        .intro-flight-layer { position: fixed; inset: 0; z-index: 101; pointer-events: none; }
        html.intro-flight .intro-flight-target { opacity: 0 !important; animation: none !important; }
        /* The real elements appear at once underneath the identical copies, then only the copies fade: no cross-fade dip. */
        html.intro-flight.intro-landed .intro-flight-target { opacity: 1 !important; }
        @keyframes intro-fade-in { from { opacity: 0; } }
        html.intro-landed .intro-flight-target .blur-xl { animation: intro-fade-in .8s ease-out both; }
        #intro-splash .splash-logo { animation: splash-logo 1.1s cubic-bezier(.2, .8, .2, 1) both, splash-glow 1.6s 1.1s ease-in-out infinite; }
        #intro-splash .splash-name {
            /* Fallback estimate (~0.72em per extrabold glyph); the inline script below measures and fits exactly. */
            font-size: clamp(1rem, calc((100vw - 3rem) / (var(--name-chars, 12) * .72)), 2.25rem);
            line-height: 1.15; letter-spacing: .02em; white-space: nowrap;
            animation: splash-text 1.2s .35s cubic-bezier(.2, .7, .2, 1) both;
        }
        /* Only when even the minimum size cannot fit: wrap into balanced lines instead of overflowing. */
        #intro-splash .splash-name.is-long { white-space: normal; text-wrap: balance; }
        #intro-splash .splash-headline { animation: intro-rise .9s .8s ease-out both; }
        #intro-splash .splash-bar { transform-origin: left; animation: splash-bar 2.4s .3s cubic-bezier(.65, 0, .35, 1) both; }

        html.intro { --intro-delay: 150ms; }
        html.intro-splash { --intro-delay: 3000ms; }
        html.intro .intro-item { opacity: 0; animation: intro-rise .9s cubic-bezier(.2, .7, .2, 1) forwards; animation-delay: calc(var(--intro-delay) + var(--i, 0) * 120ms); }
        html.intro .intro-avatar { opacity: 0; animation: intro-pop 1.1s cubic-bezier(.2, .8, .2, 1) forwards; animation-delay: calc(var(--intro-delay) + 250ms); }
        html.intro .intro-header { animation: intro-drop .7s cubic-bezier(.2, .7, .2, 1) both; animation-delay: var(--intro-delay); }
        .hero-wash, .hero-has-image .intro-glow, .hero-has-image .intro-glow-alt { transition: opacity .7s ease, background-color .7s ease; }
        @media (prefers-reduced-motion: reduce) { .hero-wash { transition: none; } }

        html.intro .intro-bg { animation: intro-ken-burns 9s cubic-bezier(.2, .6, .3, 1) both; animation-delay: calc(var(--intro-delay) - 400ms); }
        html.intro .intro-glow { animation: intro-float 12s ease-in-out infinite; }
        html.intro .intro-glow-alt { animation: intro-float 16s ease-in-out infinite reverse; }
        /* The gradient is 3x the text width: at 100% the light band sits past the left edge, at 0% past the right edge; it sweeps left → right and never rests on the text. */
        html.intro .intro-shine { background-image: linear-gradient(110deg, currentColor 42%, #c7d2fe 50%, currentColor 58%); background-size: 300% 100%; background-repeat: no-repeat; background-position: 100% 0; -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; animation: intro-shine 5s ease-in-out infinite both; animation-delay: calc(var(--intro-delay) + 900ms); }

        /* Skill bars: grow from 0 when their card is revealed, then shimmer periodically. */
        @keyframes skill-shimmer { 0% { background-position: -150% 0; } 60%, 100% { background-position: 250% 0; } }
        @keyframes skill-tip-pulse { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.5); opacity: .6; } }
        .skill-bar { width: var(--level); overflow: visible; }
        .skill-bar::after { content: ''; position: absolute; inset: 0; border-radius: inherit; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .6), transparent) no-repeat; background-size: 40% 100%; background-position: -150% 0; opacity: 0; }
        .skill-bar-tip { display: none; }
        html.intro .skill-bar { transition: width 1.4s cubic-bezier(.22, 1, .36, 1); transition-delay: calc(var(--i, 0) * 90ms + var(--j, 0) * 130ms + 250ms); }
        html.intro .skill-card:not(.is-visible) .skill-bar { width: 0; }
        html.intro .skill-card.is-visible .skill-bar::after { opacity: 1; animation: skill-shimmer 3.2s ease-in-out infinite; animation-delay: calc(var(--j, 0) * 130ms + 1.6s); }
        html.intro .skill-card .skill-bar-tip { display: block; opacity: 0; transition: opacity .3s; transition-delay: calc(var(--i, 0) * 90ms + var(--j, 0) * 130ms + 250ms); }
        html.intro .skill-card.is-visible .skill-bar-tip { opacity: 1; animation: skill-tip-pulse 2s ease-in-out infinite; animation-delay: calc(var(--j, 0) * 130ms + 1.6s); }

        /* Mobile menu links slide in one after another each time the menu opens. */
        @keyframes mobile-link-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: no-preference) {
            .mobile-menu a { animation: mobile-link-in .4s cubic-bezier(.2, .7, .2, 1) both; animation-delay: calc(var(--k, 0) * 45ms + 60ms); }
        }

        html.intro [data-reveal] { opacity: 0; transform: translateY(40px); transition: opacity .8s cubic-bezier(.2, .7, .2, 1), transform .8s cubic-bezier(.2, .7, .2, 1); transition-delay: calc(var(--i, 0) * 90ms); }
        html.intro [data-reveal].is-visible { opacity: 1; transform: none; }

        @media print {
            #intro-splash { display: none !important; }
            .intro-item, .intro-avatar, .intro-header, [data-reveal] { opacity: 1 !important; transform: none !important; filter: none !important; animation: none !important; }
            .intro-shine { -webkit-text-fill-color: currentColor !important; background: none !important; }
            .skill-bar { width: var(--level) !important; transition: none !important; }
            .skill-bar::after, .skill-bar-tip { display: none !important; }
        }
    </style>
</head>
@php
    $sections = array_filter([
        'tentang' => 'Tentang',
        'pengalaman' => $experiences->isNotEmpty() ? 'Pengalaman' : null,
        'keahlian' => $skillGroups->isNotEmpty() ? 'Keahlian' : null,
        'portofolio' => $portfolios->isNotEmpty() ? 'Portofolio' : null,
        'pendidikan' => ($educations->isNotEmpty() || $certifications->isNotEmpty()) ? 'Pendidikan' : null,
        'kontak' => 'Kontak',
    ]);
    $initials = $profile->initials();
    $cvUrl = $profile->cv_file ? Storage::url($profile->cv_file) : null;
    $heroImageUrl = $profile->hero_image ? Storage::url($profile->hero_image) : null;
    $employmentTypeStyles = [
        'Full-time' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/30',
        'Part-time' => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/30',
        'Freelance' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/30',
        'Contract' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/30',
        'Internship' => 'bg-violet-50 text-violet-700 ring-violet-600/20 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/30',
    ];
    $secondaryButton = $heroImageUrl
        ? 'border-slate-300/80 bg-white/60 text-slate-700 backdrop-blur-md hover:bg-white/90 dark:border-white/25 dark:bg-white/10 dark:text-white dark:hover:bg-white/20'
        : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800';
@endphp
<body class="bg-white font-sans text-slate-700 antialiased dark:bg-slate-950 dark:text-slate-300" x-data="{ menu: false }">
    {{-- Intro splash: shown once per browser session (see the bootstrap script in <head>). --}}
    <div id="intro-splash" class="no-print fixed inset-0 z-[100] flex-col items-center justify-center gap-6 bg-slate-950 text-white" aria-hidden="true">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(99,102,241,.35),_transparent_60%)]"></div>
        <x-brand-logo :profile="$profile" class="splash-logo relative h-24 w-24 rounded-3xl text-3xl shadow-2xl shadow-indigo-500/40 ring-4 ring-white/10" />
        @php($splashNameChars = max(1, mb_strlen($profile->full_name)))
        <div class="relative w-full max-w-3xl px-6 text-center">
            <div style="--name-chars: {{ $splashNameChars }}" class="splash-name font-extrabold">{{ $profile->full_name }}</div>
            @if ($profile->headline)
                <div class="splash-headline mx-auto mt-2 max-w-md text-sm font-medium text-balance text-indigo-300 sm:text-base">{{ $profile->headline }}</div>
            @endif
        </div>
        <div class="splash-track relative h-0.5 w-48 overflow-hidden rounded-full bg-white/10">
            <div class="splash-bar h-full w-full bg-gradient-to-r from-indigo-400 to-violet-400"></div>
        </div>
    </div>
    <script>
        // Fit the splash name on one line before the first paint: shrink between 36px and 16px; wrap (balanced) only below that.
        (() => {
            const name = document.querySelector('#intro-splash .splash-name');
            if (!name || !document.documentElement.classList.contains('intro-splash')) {
                return;
            }
            const fit = () => {
                name.classList.remove('is-long');
                name.style.fontSize = '36px';
                const available = name.clientWidth;
                const needed = name.scrollWidth;
                const size = needed > available ? Math.floor(36 * available / needed) : 36;
                name.style.fontSize = Math.max(size, 16) + 'px';
                name.classList.toggle('is-long', size < 16);
            };
            fit();
            document.fonts?.ready.then(fit);
            window.addEventListener('resize', fit);
        })();
    </script>

    <x-flash />

    {{-- Sticky header --}}
    <header class="intro-header no-print sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur dark:border-slate-800/70 dark:bg-slate-950/80">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="#tentang" class="flex min-w-0 items-center gap-2 font-bold text-slate-900 dark:text-white">
                <x-brand-logo :profile="$profile" class="h-9 w-9 shrink-0 rounded-xl text-xs ring-2 ring-indigo-500/30" />
                <span class="truncate text-sm sm:text-base md:hidden lg:block" title="{{ $profile->full_name }}">{{ $profile->full_name }}</span>
            </a>
            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($sections as $id => $label)
                    <a href="#{{ $id }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex shrink-0 items-center gap-2">
                <x-theme-toggle />
                <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()" aria-controls="mobile-menu" aria-label="Menu"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 transition-colors duration-300 md:hidden dark:border-slate-700"
                        :class="menu ? 'bg-slate-100 dark:bg-slate-800' : ''">
                    <x-icon name="menu" class="absolute h-4 w-4 transition-all duration-300 ease-out motion-reduce:transition-none" x-bind:class="menu ? 'rotate-90 scale-50 opacity-0' : 'rotate-0 scale-100 opacity-100'" />
                    <x-icon name="x" class="absolute h-4 w-4 transition-all duration-300 ease-out motion-reduce:transition-none" x-bind:class="menu ? 'rotate-0 scale-100 opacity-100' : '-rotate-90 scale-50 opacity-0'" />
                </button>
            </div>
        </div>
        {{-- Mobile menu: floats over the page (absolute) so the content below never moves. --}}
        <nav id="mobile-menu" x-show="menu" x-cloak @keydown.escape.window="menu = false"
             x-transition:enter="transition duration-300 ease-out motion-reduce:transition-none"
             x-transition:enter-start="opacity-0 -translate-y-3 scale-y-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-y-100"
             x-transition:leave="transition duration-200 ease-in motion-reduce:transition-none"
             x-transition:leave-start="opacity-100 translate-y-0 scale-y-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-y-95"
             class="mobile-menu absolute inset-x-0 top-full origin-top rounded-b-2xl border-b border-slate-200 bg-white/95 px-4 pt-2 pb-4 shadow-xl shadow-slate-900/10 backdrop-blur-xl md:hidden dark:border-slate-800 dark:bg-slate-950/95">
            @foreach ($sections as $id => $label)
                <a href="#{{ $id }}" @click="menu = false" style="--k: {{ $loop->index }}"
                   class="flex items-center justify-between rounded-xl px-3 py-3 text-base font-medium text-slate-700 transition-colors hover:bg-slate-100 active:bg-slate-200 dark:text-slate-200 dark:hover:bg-slate-800 dark:active:bg-slate-700">
                    {{ $label }}
                    <x-icon name="arrow-right" class="h-4 w-4 text-slate-400" />
                </a>
            @endforeach
        </nav>
    </header>

    {{-- Dim the page behind the open mobile menu; tapping it closes the menu. --}}
    <div x-show="menu" x-cloak @click="menu = false"
         x-transition:enter="transition-opacity duration-300 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="no-print fixed inset-0 z-30 bg-slate-950/40 backdrop-blur-[2px] md:hidden" aria-hidden="true"></div>

    <main>
        {{-- Hero / About --}}
        {{-- With a background image the hero is scoped to the "dark" variant so all text turns light. --}}
        <section id="tentang" @class(['hero relative isolate scroll-mt-16 overflow-hidden', 'hero-has-image flex min-h-[calc(100vh-4rem)] items-center bg-white dark:bg-slate-950' => $heroImageUrl])>
            @if ($heroImageUrl)
                <div class="no-print pointer-events-none absolute inset-0 -z-10">
                    <img src="{{ $heroImageUrl }}" alt="" class="intro-bg h-full w-full scale-105 object-cover" fetchpriority="high">
                    {{-- Colour wash follows the chosen theme; the two layers cross-fade when the theme is toggled. --}}
                    <div class="hero-wash absolute inset-0 opacity-100 dark:opacity-0">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-indigo-100/20"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/10 to-white/30"></div>
                    </div>
                    <div class="hero-wash absolute inset-0 opacity-0 dark:opacity-100">
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/60 to-indigo-950/10"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/20"></div>
                    </div>
                    <div class="intro-glow absolute -top-32 -right-32 h-96 w-96 rounded-full bg-indigo-300/40 blur-3xl dark:bg-indigo-500/30"></div>
                    <div class="intro-glow-alt absolute -bottom-40 left-1/4 h-96 w-96 rounded-full bg-violet-300/30 blur-3xl dark:bg-violet-600/20"></div>
                </div>
            @else
                <div class="no-print pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-100 via-white to-white dark:from-indigo-950/60 dark:via-slate-950 dark:to-slate-950"></div>
            @endif
            <div class="mx-auto grid w-full max-w-6xl items-center gap-10 px-4 py-20 sm:px-6 md:grid-cols-[1fr_auto] md:py-28">
                <div>
                    @if ($profile->availability_status)
                        <span style="--i: 0" class="intro-item mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                            <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span></span>
                            {{ $profile->availability_status }}
                        </span>
                    @endif
                    <h1 style="--i: 1" class="intro-item text-4xl font-extrabold tracking-tight text-slate-900 drop-shadow-sm sm:text-5xl lg:text-7xl dark:text-white">{{ $profile->full_name }}</h1>
                    @if ($profile->headline)
                        <p style="--i: 2" class="intro-item mt-3 text-lg font-semibold text-indigo-600 sm:text-xl dark:text-indigo-400"><span class="intro-shine">{{ $profile->headline }}</span></p>
                    @endif
                    @if ($profile->bio)
                        <p style="--i: 3" class="intro-item mt-6 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-300">{!! nl2br(e($profile->bio)) !!}</p>
                    @endif

                    <ul style="--i: 4" class="intro-item mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600 dark:text-slate-300">
                        @if ($profile->location)
                            <li class="flex items-center gap-2"><x-icon name="map-pin" class="h-5 w-5" />{{ $profile->location }}</li>
                        @endif
                        @if ($profile->email)
                            <li class="flex items-center gap-2"><x-icon name="mail" class="h-5 w-5" /><a href="mailto:{{ $profile->email }}" class="hover:text-indigo-600">{{ $profile->email }}</a></li>
                        @endif
                        @if ($profile->phone)
                            <li class="flex items-center gap-2"><x-icon name="whatsapp" class="h-5 w-5" /><a href="{{ $profile->whatsappUrl() }}" target="_blank" rel="noopener" class="hover:text-indigo-600">{{ $profile->phone }}</a></li>
                        @endif
                    </ul>

                    @if ($profile->socialLinks())
                        <ul style="--i: 5" class="intro-item mt-5 flex flex-wrap gap-2 text-sm">
                            @foreach ($profile->socialLinks() as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener" @class(['inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 font-medium transition', 'border-slate-300/80 bg-white/60 text-slate-700 backdrop-blur-md hover:bg-white/90 dark:border-white/20 dark:bg-white/10 dark:text-white dark:hover:bg-white/20' => $heroImageUrl, 'border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:text-indigo-400' => ! $heroImageUrl])>
                                        <span @class(['flex h-5 w-5 items-center justify-center', 'rounded bg-white p-0.5' => $heroImageUrl])><x-icon :name="$link['icon']" @class(['h-4 w-4', 'dark:invert' => ! $heroImageUrl && in_array($link['icon'], ['github', 'x-twitter'])]) /></span>
                                        {{ $link['label'] }} <span class="hidden print:inline">({{ $link['url'] }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div style="--i: 6" class="intro-item no-print mt-8 flex flex-wrap gap-3">
                        <a href="#kontak" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-500">
                            <x-icon name="send" class="h-5 w-5" /> Hubungi Saya
                        </a>
                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border px-5 py-3 text-sm font-semibold transition {{ $secondaryButton }}">
                            <x-icon name="printer" class="h-5 w-5" /> Cetak / Simpan PDF
                        </button>
                        @if ($cvUrl)
                            <a href="{{ $cvUrl }}" target="_blank" download class="inline-flex items-center gap-2 rounded-xl border px-5 py-3 text-sm font-semibold transition {{ $secondaryButton }}">
                                <x-icon name="file-text" class="h-5 w-5" /> Unduh CV
                            </a>
                        @endif
                    </div>
                </div>

                <div class="intro-avatar order-first md:order-last">
                    @if ($profile->avatar)
                        <div class="relative">
                            @if ($heroImageUrl)
                                <div class="no-print absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-indigo-400/50 to-violet-400/30 blur-xl dark:from-indigo-500/60 dark:to-violet-500/40"></div>
                            @endif
                            <img src="{{ Storage::url($profile->avatar) }}" alt="Foto {{ $profile->full_name }}" @class(['relative aspect-[4/5] w-40 rounded-3xl object-cover object-top shadow-2xl ring-4 sm:w-56 lg:w-72 print:w-28 print:shadow-none', 'ring-white/80 dark:ring-white/20' => $heroImageUrl, 'ring-white dark:ring-slate-800' => ! $heroImageUrl])>
                        </div>
                    @else
                        <div class="flex h-40 w-40 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-500 to-violet-600 text-5xl font-extrabold text-white shadow-2xl sm:h-56 sm:w-56 lg:h-72 lg:w-72 lg:text-7xl print:hidden">{{ $initials }}</div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Experience --}}
        @if ($experiences->isNotEmpty())
            <section id="pengalaman" class="scroll-mt-16 py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Pengalaman Kerja</h2>
                    <ol class="relative mt-10 space-y-6 border-l-2 border-slate-200 pl-6 sm:space-y-8 sm:pl-8 dark:border-slate-800">
                        @foreach ($experiences as $experience)
                            <li data-reveal style="--i: {{ $loop->index % 3 }}" class="print-break-avoid relative">
                                <span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full border-4 border-white sm:-left-[41px] {{ $experience->is_current ? 'bg-emerald-500' : 'bg-indigo-500' }} dark:border-slate-950"></span>
                                <div class="print-plain rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                                    {{-- Mobile: period + type sit in one row under the title; sm+: right-aligned column. --}}
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                        <div class="flex min-w-0 items-center gap-3">
                                            @if ($experience->logo)
                                                <img src="{{ Storage::url($experience->logo) }}" alt="{{ $experience->company }}" class="h-11 w-11 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1 dark:border-slate-700">
                                            @endif
                                            <div class="min-w-0">
                                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $experience->position }}</h3>
                                                <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ $experience->company }}@if ($experience->location) · <span class="text-slate-500 dark:text-slate-400">{{ $experience->location }}</span>@endif</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3 text-sm sm:shrink-0 sm:flex-col sm:items-end sm:gap-1.5 sm:border-0 sm:pt-0 dark:border-slate-800">
                                            <span class="font-medium whitespace-nowrap text-slate-700 dark:text-slate-300">{{ $experience->period() }}</span>
                                            <span @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap ring-1 ring-inset',
                                                $employmentTypeStyles[$experience->employment_type] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-400/20',
                                            ])>
                                                @if ($experience->is_current)
                                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                @endif
                                                {{ $experience->employment_type }}
                                            </span>
                                        </div>
                                    </div>
                                    @if ($experience->bulletPoints())
                                        <ul class="mt-4 list-disc space-y-1.5 pl-5 text-sm leading-relaxed marker:text-indigo-500">
                                            @foreach ($experience->bulletPoints() as $point)
                                                <li>{{ $point }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        {{-- Skills --}}
        @if ($skillGroups->isNotEmpty())
            <section id="keahlian" class="scroll-mt-16 bg-slate-50 py-20 dark:bg-slate-900/40 print:bg-white">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Keahlian</h2>
                    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skillGroups as $category => $skills)
                            <div data-reveal style="--i: {{ $loop->index }}" class="skill-card print-break-avoid print-plain rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $category }}</h3>
                                <ul class="mt-5 space-y-4">
                                    @foreach ($skills as $skill)
                                        <li>
                                            <div class="flex justify-between text-sm">
                                                <span class="font-medium text-slate-700 dark:text-slate-300">{{ $skill->name }}</span>
                                                <span class="text-xs text-slate-500">{{ $skill->levelLabel() }} · <span class="font-semibold tabular-nums text-indigo-600 dark:text-indigo-400"><span data-count-to="{{ $skill->proficiency }}" style="--j: {{ $loop->index }}">{{ $skill->proficiency }}</span>%</span></span>
                                            </div>
                                            <div class="mt-1.5 h-2 rounded-full bg-slate-100 dark:bg-slate-800">
                                                <div class="skill-bar relative h-2 rounded-full bg-gradient-to-r from-indigo-500 to-violet-500" style="--level: {{ $skill->proficiency }}%; --j: {{ $loop->index }}">
                                                    <span class="skill-bar-tip no-print absolute top-1/2 -right-1 h-3 w-3 -translate-y-1/2 rounded-full bg-violet-400 shadow-[0_0_10px_3px_rgba(139,92,246,.6)]"></span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Portfolio --}}
        @if ($portfolios->isNotEmpty())
            <section id="portofolio" class="scroll-mt-16 py-20"
                     x-data="{ filter: 'all', active: null, items: @js($portfolioItems) }"
                     @keydown.escape.window="active = null">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Portofolio</h2>
                        @if ($portfolioCategories->count() > 1)
                            <div class="no-print flex flex-wrap gap-2">
                                <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'" class="rounded-full px-4 py-1.5 text-sm font-medium transition">Semua</button>
                                @foreach ($portfolioCategories as $category)
                                    <button type="button" @click="filter = @js($category)" :class="filter === @js($category) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'" class="rounded-full px-4 py-1.5 text-sm font-medium transition">{{ $category }}</button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div data-reveal class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($portfolios as $portfolio)
                            <article x-show="filter === 'all' || filter === @js($portfolio->category)" x-transition.opacity
                                     class="print-break-avoid print-plain group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                                <button type="button" @click="active = {{ $portfolio->id }}" class="no-print relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
                                    @if ($portfolio->imageUrl())
                                        <img src="{{ $portfolio->imageUrl() }}" alt="{{ $portfolio->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-500/80 to-violet-600/80 p-6 text-center text-lg font-bold text-white">{{ $portfolio->title }}</div>
                                    @endif
                                    @if ($portfolio->is_featured)
                                        <span class="absolute top-3 left-3 rounded-full bg-amber-400 px-2.5 py-0.5 text-xs font-bold text-amber-950">Unggulan</span>
                                    @endif
                                </button>
                                <div class="flex flex-1 flex-col p-5">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-indigo-600 dark:text-indigo-400">{{ $portfolio->category }}</span>
                                    <h3 class="mt-1 text-lg font-bold text-slate-900 dark:text-white">{{ $portfolio->title }}</h3>
                                    @if ($portfolio->summary)
                                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $portfolio->summary }}</p>
                                    @endif
                                    @if ($portfolio->technologies)
                                        <ul class="mt-4 flex flex-wrap gap-1.5">
                                            @foreach ($portfolio->technologies as $technology)
                                                <li class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $technology }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <button type="button" @click="active = {{ $portfolio->id }}" class="no-print mt-5 self-start text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Lihat detail <x-icon name="arrow-right" class="h-4 w-4" /></button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Detail modal --}}
                <div x-show="active" x-cloak class="no-print fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
                    <div x-show="active" x-transition.opacity @click="active = null" class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
                    <template x-if="active">
                        <div x-transition class="relative max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl dark:bg-slate-900">
                            <button type="button" @click="active = null" class="absolute top-3 right-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70" aria-label="Tutup"><x-icon name="x" class="h-5 w-5" /></button>
                            <template x-if="items[active].image">
                                <img :src="items[active].image" :alt="items[active].title" class="w-full object-contain bg-slate-100 dark:bg-slate-800">
                            </template>
                            <div class="p-6 sm:p-8">
                                <span class="text-xs font-semibold uppercase tracking-wide text-indigo-600 dark:text-indigo-400" x-text="items[active].category"></span>
                                <h3 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white" x-text="items[active].title"></h3>
                                <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-600 dark:text-slate-400" x-text="items[active].description"></p>
                                <ul class="mt-5 flex flex-wrap gap-1.5">
                                    <template x-for="tech in items[active].technologies" :key="tech">
                                        <li class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300" x-text="tech"></li>
                                    </template>
                                </ul>
                                <div class="mt-6 flex flex-wrap gap-3">
                                    <template x-if="items[active].demo_url">
                                        <a :href="items[active].demo_url" target="_blank" rel="noopener" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Lihat Demo <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                                    </template>
                                    <template x-if="items[active].repository_url">
                                        <a :href="items[active].repository_url" target="_blank" rel="noopener" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Repository</a>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>
        @endif

        {{-- Education & certifications --}}
        @if ($educations->isNotEmpty() || $certifications->isNotEmpty())
            <section id="pendidikan" class="scroll-mt-16 bg-slate-50 py-20 dark:bg-slate-900/40 print:bg-white">
                <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 {{ $educations->isNotEmpty() && $certifications->isNotEmpty() ? 'lg:grid-cols-2' : '' }}">
                    @if ($educations->isNotEmpty())
                        <div>
                            <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Pendidikan</h2>
                            <ul class="mt-8 space-y-4">
                                @foreach ($educations as $education)
                                    <li data-reveal style="--i: {{ $loop->index }}" class="print-break-avoid print-plain flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                                        @if ($education->logo)
                                            <img src="{{ Storage::url($education->logo) }}" alt="{{ $education->institution }}" class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1 dark:border-slate-700">
                                        @else
                                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400"><x-icon name="graduation-cap" class="h-8 w-8" /></span>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-slate-900 dark:text-white">{{ $education->institution }}</h3>
                                            <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ $education->degree }}</p>
                                            <p class="text-sm text-slate-500">{{ $education->start_year }} — {{ $education->end_year ?? 'Sekarang' }}</p>
                                            @if ($education->description)
                                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $education->description }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($certifications->isNotEmpty())
                        <div>
                            <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Sertifikasi & Penghargaan</h2>
                            <ul class="mt-8 space-y-4">
                                @foreach ($certifications as $certification)
                                    <li data-reveal style="--i: {{ $loop->index }}" class="print-break-avoid print-plain flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400"><x-icon name="award" class="h-8 w-8" /></span>
                                        <div>
                                            <h3 class="font-bold text-slate-900 dark:text-white">{{ $certification->name }}</h3>
                                            <p class="text-sm text-slate-500">{{ $certification->issuer }}@if ($certification->year) · {{ $certification->year }}@endif</p>
                                            @if ($certification->credential_id)
                                                <p class="mt-1 text-xs text-slate-500">ID: {{ $certification->credential_id }}</p>
                                            @endif
                                            @if ($certification->credential_url)
                                                <a href="{{ $certification->credential_url }}" target="_blank" rel="noopener" class="no-print mt-1 inline-block text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Verifikasi <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- Contact --}}
        <section id="kontak" class="no-print scroll-mt-16 py-20">
            <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[2fr_3fr]">
                <div>
                    <h2 data-reveal class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Mari Bekerja Sama</h2>
                    <p class="mt-4 leading-relaxed text-slate-600 dark:text-slate-400">Punya proyek, tawaran pekerjaan, atau sekadar ingin berdiskusi? Kirim pesan dan saya akan membalas secepatnya.</p>
                    <ul class="mt-8 space-y-4 text-sm">
                        @if ($profile->email)
                            <li><a href="mailto:{{ $profile->email }}" class="flex items-center gap-3 hover:text-indigo-600"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400"><x-icon name="mail" class="h-6 w-6" /></span>{{ $profile->email }}</a></li>
                        @endif
                        @if ($profile->phone)
                            <li><a href="{{ $profile->whatsappUrl() }}" target="_blank" rel="noopener" class="flex items-center gap-3 hover:text-indigo-600"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400"><x-icon name="whatsapp" class="h-6 w-6" /></span>WhatsApp {{ $profile->phone }}</a></li>
                        @endif
                        @if ($profile->location)
                            <li class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300"><x-icon name="map-pin" class="h-6 w-6" /></span>{{ $profile->location }}</li>
                        @endif
                    </ul>
                </div>

                <form data-reveal method="POST" action="{{ route('contact.store') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Jangan isi kolom ini</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.field name="name" label="Nama" required maxlength="100" />
                        <x-admin.field name="contact" label="Email / WhatsApp" required maxlength="150" />
                    </div>
                    <x-admin.field name="subject" label="Subjek" maxlength="150" />
                    <x-admin.field name="body" label="Pesan" type="textarea" rows="5" required />
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-500 sm:w-auto">
                        <x-icon name="send" class="h-5 w-5" /> Kirim Pesan
                    </button>
                </form>
            </div>
        </section>
    </main>

    <x-print-cv :profile="$profile" :experiences="$experiences" :educations="$educations" :skill-groups="$skillGroups"
                :portfolios="$portfolios" :certifications="$certifications" />

    <footer class="no-print border-t border-slate-200 py-8 text-center text-sm text-slate-500 dark:border-slate-800">
        &copy; {{ now()->year }} {{ $profile->full_name }}. All rights reserved.
    </footer>

    <script>
        (() => {
            const root = document.documentElement;

            const splash = document.getElementById('intro-splash');

            /**
             * Fly the splash photo and name to the hero photo and heading (FLIP with the Web Animations API),
             * so the splash hands over to the landing page instead of disappearing. Returns false when the
             * targets are missing or off-screen, so the caller can fall back to the plain wipe.
             */
            const flyToHero = (finishSplash) => {
                const logo = splash.querySelector('.splash-logo');
                const name = splash.querySelector('.splash-name');
                const avatarWrap = document.querySelector('#tentang .intro-avatar');
                const avatar = avatarWrap?.querySelector('img');
                const headerLogo = document.querySelector('header a[href="#tentang"] > :first-child');
                const heading = document.querySelector('#tentang h1');
                const photoTarget = avatar || headerLogo;
                if (!logo || !name || !heading || !photoTarget || typeof Element.prototype.animate !== 'function') {
                    return false;
                }

                // Hide the landing targets and drop their own entrance animation, so they measure at their final layout.
                const targets = [heading, avatar ? avatarWrap : headerLogo];
                targets.forEach((element) => element.classList.add('intro-flight-target'));
                root.classList.add('intro-flight');

                const rectOf = (element) => {
                    const rect = element.getBoundingClientRect();
                    // The sticky header is still mid "drop" animation: use its resting position (top 0).
                    const header = element.closest('header');
                    const offset = header ? header.getBoundingClientRect().top : 0;
                    return { left: rect.left, top: rect.top - offset, width: rect.width, height: rect.height };
                };
                const photoTo = rectOf(photoTarget);
                const headingTo = rectOf(heading);
                const onScreen = (rect) => rect.top < innerHeight && rect.top + rect.height > 0;
                if (!onScreen(photoTo) || !onScreen(headingTo)) {
                    root.classList.remove('intro-flight');
                    targets.forEach((element) => element.classList.remove('intro-flight-target'));
                    return false;
                }

                const duration = 1100;
                const easing = 'cubic-bezier(.65, 0, .25, 1)';
                const layer = document.createElement('div');
                layer.className = 'intro-flight-layer';
                document.body.appendChild(layer);
                const flights = [];

                // Photo: the square splash logo morphs into the hero portrait, cross-fading to the real photo mid-flight.
                const logoFrom = logo.getBoundingClientRect();
                const photoStyle = getComputedStyle(photoTarget);
                const box = document.createElement('div');
                Object.assign(box.style, { position: 'fixed', overflow: 'hidden', left: logoFrom.left + 'px', top: logoFrom.top + 'px', width: logoFrom.width + 'px', height: logoFrom.height + 'px' });
                const logoCopy = logo.cloneNode(true);
                logoCopy.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;margin:0;animation:none;filter:none;box-shadow:none;border-radius:0;';
                box.appendChild(logoCopy);
                if (photoTarget.tagName === 'IMG') {
                    const photoCopy = document.createElement('img');
                    photoCopy.src = photoTarget.currentSrc || photoTarget.src;
                    photoCopy.alt = '';
                    photoCopy.style.cssText = `position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:${photoStyle.objectPosition};opacity:0;`;
                    box.appendChild(photoCopy);
                    photoCopy.animate([{ opacity: 0 }, { opacity: 0, offset: 0.3 }, { opacity: 1, offset: 0.75 }, { opacity: 1 }], { duration, fill: 'forwards' });
                }
                layer.appendChild(box);
                logo.style.visibility = 'hidden';
                flights.push(box.animate([
                    { left: logoFrom.left + 'px', top: logoFrom.top + 'px', width: logoFrom.width + 'px', height: logoFrom.height + 'px', borderRadius: getComputedStyle(logo).borderRadius, boxShadow: '0 25px 50px -12px rgba(99, 102, 241, .45)' },
                    { left: photoTo.left + 'px', top: photoTo.top + 'px', width: photoTo.width + 'px', height: photoTo.height + 'px', borderRadius: photoStyle.borderRadius, boxShadow: photoStyle.boxShadow === 'none' ? '0 0 0 0 transparent' : photoStyle.boxShadow },
                ], { duration, easing, fill: 'forwards' }).finished);

                // Name: the splash text glides and scales onto the first line of the hero heading, taking its colour.
                const nameFrom = name.getBoundingClientRect();
                const nameStyle = getComputedStyle(name);
                const headingStyle = getComputedStyle(heading);
                const firstLine = (element) => {
                    const range = document.createRange();
                    range.selectNodeContents(element);
                    return range.getClientRects()[0] || element.getBoundingClientRect();
                };
                const lineFrom = firstLine(name);
                const lineTo = firstLine(heading);
                const fontScale = parseFloat(headingStyle.fontSize) / parseFloat(nameStyle.fontSize);
                // A heading that wraps on small screens: shrink the flying copy to the heading width instead of overflowing.
                const scale = Math.min(fontScale, heading.clientWidth / Math.max(lineFrom.width, 1));
                // One-line names: anchor the copy at the first glyph (left-aligned), so the letter-spacing change cannot shift it.
                const singleLine = nameStyle.whiteSpace === 'nowrap';
                const copyLeft = singleLine ? lineFrom.left : nameFrom.left;
                const dx = lineTo.left - copyLeft - scale * (lineFrom.left - copyLeft);
                const dy = lineTo.top - nameFrom.top - scale * (lineFrom.top - nameFrom.top);
                const nameCopy = document.createElement('div');
                nameCopy.textContent = name.textContent;
                ['fontFamily', 'fontSize', 'fontWeight', 'lineHeight', 'letterSpacing', 'whiteSpace', 'textAlign'].forEach((property) => {
                    nameCopy.style[property] = nameStyle[property];
                });
                Object.assign(nameCopy.style, { position: 'fixed', margin: '0', left: copyLeft + 'px', top: nameFrom.top + 'px', width: singleLine ? 'max-content' : nameFrom.width + 'px', textAlign: singleLine ? 'left' : 'center', transformOrigin: '0 0', color: '#fff', textWrap: 'balance' });
                layer.appendChild(nameCopy);
                name.style.visibility = 'hidden';
                flights.push(nameCopy.animate([
                    { transform: 'none', color: '#ffffff', letterSpacing: nameStyle.letterSpacing },
                    // Letter spacing is in the copy's own (unscaled) pixels, so divide the heading's by the scale.
                    { transform: `translate(${dx}px, ${dy}px) scale(${scale})`, color: headingStyle.color, letterSpacing: (parseFloat(headingStyle.letterSpacing) || 0) / scale + 'px' },
                ], { duration, easing, fill: 'forwards' }).finished);

                splash.classList.add('is-flying');

                let landed = false;
                const land = () => {
                    if (landed) {
                        return;
                    }
                    landed = true;
                    root.classList.add('intro-landed');
                    finishSplash();
                    layer.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 400, easing: 'ease-out', fill: 'forwards' }).finished
                        .catch(() => {})
                        // The targets keep their landed state: re-enabling their entrance animation would replay it.
                        .finally(() => layer.remove());
                    // Background tabs may never finish the fade: clean up regardless.
                    setTimeout(() => layer.isConnected && layer.remove(), 1000);
                };
                Promise.all(flights).then(land, land);
                setTimeout(land, duration + 600);
                return true;
            };

            if (root.classList.contains('intro-splash') && splash) {
                try { sessionStorage.setItem('intro-seen', '1'); } catch (e) {}
                const finishSplash = () => {
                    if (splash.isConnected) {
                        splash.remove();
                        root.classList.add('intro-done');
                    }
                };
                const wipeAway = () => {
                    splash.classList.add('is-leaving');
                    splash.addEventListener('animationend', finishSplash, { once: true });
                    // Safety net: never let the splash block the page if animationend does not fire (e.g. background tab).
                    setTimeout(finishSplash, 1500);
                };
                setTimeout(() => {
                    try {
                        if (!flyToHero(finishSplash)) {
                            wipeAway();
                        }
                    } catch (error) {
                        wipeAway();
                    }
                }, 2800);
            } else if (splash) {
                splash.remove();
            }

            const countUp = (container) => {
                const cardIndex = parseInt(getComputedStyle(container).getPropertyValue('--i'), 10) || 0;
                container.querySelectorAll('[data-count-to]').forEach((counter) => {
                    const target = parseInt(counter.dataset.countTo, 10);
                    const index = parseInt(counter.style.getPropertyValue('--j'), 10) || 0;
                    const delay = cardIndex * 90 + index * 130 + 250;
                    const duration = 1400;
                    setTimeout(() => {
                        const start = performance.now();
                        const tick = (now) => {
                            const progress = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - progress, 4);
                            counter.textContent = Math.round(target * eased);
                            if (progress < 1) {
                                requestAnimationFrame(tick);
                            }
                        };
                        requestAnimationFrame(tick);
                    }, delay);
                });
            };

            const revealItems = document.querySelectorAll('[data-reveal]');
            if (!root.classList.contains('intro') || !('IntersectionObserver' in window)) {
                revealItems.forEach((item) => item.classList.add('is-visible'));
                return;
            }
            document.querySelectorAll('[data-count-to]').forEach((counter) => { counter.textContent = '0'; });
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        if (entry.target.classList.contains('skill-card')) {
                            countUp(entry.target);
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealItems.forEach((item) => observer.observe(item));
        })();
    </script>
</body>
</html>

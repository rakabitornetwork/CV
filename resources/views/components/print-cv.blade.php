@props(['profile', 'experiences', 'educations', 'skillGroups', 'portfolios', 'certifications'])

@php
    $displayUrl = fn (?string $url): string => rtrim(preg_replace('#^https?://(www\.)?#', '', (string) $url), '/');
    $projects = $portfolios->take(3);
@endphp

{{-- Print-only CV document: hidden on screen, replaces the landing page in the print dialog. --}}
<div id="print-cv" aria-hidden="true">
    <style>
        #print-cv { display: none; }

        @media print {
            @page { size: A4; margin: 11mm 12mm 10mm; }

            html, body { background: #fff !important; }
            body > *:not(#print-cv) { display: none !important; }
            #print-cv { display: block !important; }

            #print-cv {
                --ink: #0f172a; --muted: #475569; --soft: #64748b; --line: #e2e8f0; --accent: #4f46e5; --accent-soft: #eef2ff; --panel: #f8fafc;
                color: var(--ink); font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; font-size: 8.5pt; line-height: 1.4;
                -webkit-print-color-adjust: exact; print-color-adjust: exact;
            }
            #print-cv * { box-sizing: border-box; }
            #print-cv a { color: inherit; text-decoration: none; }
            #print-cv p { margin: 0; }
            #print-cv ul { margin: 0; padding: 0; list-style: none; }

            /* Header */
            #print-cv .cv-header { display: flex; align-items: center; gap: 6mm; padding-bottom: 4mm; border-bottom: 0.6mm solid var(--accent); }
            #print-cv .cv-photo { width: 25mm; height: 31.25mm; border-radius: 3mm; object-fit: cover; flex-shrink: 0; }
            #print-cv .cv-name { font-size: 25pt; font-weight: 800; letter-spacing: -0.02em; line-height: 1.05; margin: 0; }
            #print-cv .cv-headline { margin-top: 1.5mm; font-size: 11pt; font-weight: 600; color: var(--accent); }
            #print-cv .cv-contact { display: flex; flex-wrap: wrap; gap: 1.2mm 5mm; margin-top: 3.5mm; color: var(--muted); font-size: 8.3pt; }
            #print-cv .cv-contact li { display: flex; align-items: center; gap: 1.5mm; }
            #print-cv .cv-contact img { width: 3.6mm; height: 3.6mm; }
            #print-cv .cv-status { display: inline-block; margin-top: 2.5mm; padding: 0.6mm 2.5mm; border-radius: 10mm; background: #ecfdf5; color: #047857; font-size: 7.5pt; font-weight: 600; }

            /* Two-column body */
            #print-cv .cv-body { display: grid; grid-template-columns: 1fr 58mm; gap: 7mm; margin-top: 5mm; }
            #print-cv .cv-side { background: var(--panel); border-radius: 3mm; padding: 4.5mm 4.5mm; align-self: start; -webkit-box-decoration-break: clone; box-decoration-break: clone; }
            #print-cv section + section { margin-top: 4.5mm; }
            #print-cv .cv-title { display: flex; align-items: center; gap: 2mm; margin: 0 0 2.4mm; font-size: 8.2pt; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); break-after: avoid; }
            #print-cv .cv-title::after { content: ''; flex: 1; height: 0.25mm; background: var(--line); }
            #print-cv .cv-side .cv-title::after { display: none; }

            #print-cv .cv-summary { color: var(--muted); text-align: justify; }

            /* Entries */
            #print-cv .cv-entry { break-inside: avoid; }
            #print-cv .cv-entry + .cv-entry { margin-top: 3mm; }
            #print-cv .cv-entry-head { display: flex; justify-content: space-between; align-items: baseline; gap: 3mm; }
            #print-cv .cv-entry-title { font-size: 9.6pt; font-weight: 700; }
            #print-cv .cv-entry-meta { flex-shrink: 0; font-size: 7.8pt; font-weight: 600; color: var(--soft); white-space: nowrap; }
            #print-cv .cv-entry-sub { color: var(--accent); font-weight: 600; font-size: 8.4pt; }
            #print-cv .cv-entry-sub span { color: var(--soft); font-weight: 500; }
            #print-cv .cv-bullets { margin-top: 1.2mm !important; }
            #print-cv .cv-bullets li { position: relative; padding-left: 3.5mm; color: var(--muted); }
            #print-cv .cv-bullets li + li { margin-top: 0.5mm; }
            #print-cv .cv-bullets li::before { content: ''; position: absolute; left: 0.4mm; top: 1.9mm; width: 1.2mm; height: 1.2mm; border-radius: 50%; background: var(--accent); }
            #print-cv .cv-tags { margin-top: 1.4mm; font-size: 7.6pt; color: var(--soft); }
            #print-cv .cv-tags b { color: var(--accent); font-weight: 600; }
            #print-cv .cv-project-desc { margin-top: 0.8mm; color: var(--muted); }

            /* Sidebar */
            #print-cv .cv-skill-group { break-inside: avoid; }
            #print-cv .cv-skill-group + .cv-skill-group { margin-top: 2.6mm; }
            #print-cv .cv-skill-category { font-size: 7.8pt; font-weight: 700; margin-bottom: 1.5mm; }
            #print-cv .cv-skill + .cv-skill { margin-top: 0.8mm; }
            #print-cv .cv-skill-row { display: flex; justify-content: space-between; font-size: 7.8pt; color: var(--muted); }
            #print-cv .cv-skill-row span:last-child { color: var(--soft); font-size: 7pt; }
            #print-cv .cv-bar { height: 1.1mm; margin-top: 0.6mm; border-radius: 1mm; background: var(--line); overflow: hidden; }
            #print-cv .cv-bar > i { display: block; height: 100%; border-radius: 1mm; background: linear-gradient(90deg, #6366f1, #8b5cf6); }
            #print-cv .cv-side .cv-entry + .cv-entry { margin-top: 2.2mm; }
            #print-cv .cv-side .cv-entry-title { font-size: 8.4pt; }
            #print-cv .cv-side-text { font-size: 7.8pt; color: var(--muted); }
            #print-cv .cv-side-meta { font-size: 7.4pt; color: var(--soft); }
            
            #print-cv .cv-cert-list li { break-inside: avoid; padding-left: 2.4mm; border-left: 0.5mm solid #c7d2fe; }
            #print-cv .cv-cert-list li + li { margin-top: 1.8mm; }
            #print-cv .cv-cert-name { font-size: 7.9pt; font-weight: 700; line-height: 1.3; }
        }
    </style>

    <header class="cv-header">
        @if ($profile->avatar)
            <img class="cv-photo" src="{{ Storage::url($profile->avatar) }}" alt="">
        @endif
        <div>
            <h1 class="cv-name">{{ $profile->full_name }}</h1>
            @if ($profile->headline)
                <p class="cv-headline">{{ $profile->headline }}</p>
            @endif
            <ul class="cv-contact">
                @if ($profile->email)
                    <li><x-icon name="mail" loading="eager" />{{ $profile->email }}</li>
                @endif
                @if ($profile->phone)
                    <li><x-icon name="whatsapp" loading="eager" />{{ $profile->phone }}</li>
                @endif
                @if ($profile->location)
                    <li><x-icon name="map-pin" loading="eager" />{{ $profile->location }}</li>
                @endif
                @foreach ($profile->socialLinks() as $link)
                    <li><x-icon :name="$link['icon']" loading="eager" />{{ $displayUrl($link['url']) }}</li>
                @endforeach
            </ul>
            @if ($profile->availability_status)
                <span class="cv-status">{{ $profile->availability_status }}</span>
            @endif
        </div>
    </header>

    <div class="cv-body">
        <div class="cv-main">
            @if ($profile->bio)
                <section>
                    <h2 class="cv-title">Profil</h2>
                    <p class="cv-summary">{{ $profile->bio }}</p>
                </section>
            @endif

            @if ($experiences->isNotEmpty())
                <section>
                    <h2 class="cv-title">Pengalaman Kerja</h2>
                    @foreach ($experiences as $experience)
                        <article class="cv-entry">
                            <div class="cv-entry-head">
                                <span class="cv-entry-title">{{ $experience->position }}</span>
                                <span class="cv-entry-meta">{{ $experience->period() }}</span>
                            </div>
                            <p class="cv-entry-sub">{{ $experience->company }}<span>@if ($experience->location) · {{ $experience->location }}@endif · {{ $experience->employment_type }}</span></p>
                            @if ($experience->bulletPoints())
                                <ul class="cv-bullets">
                                    @foreach ($experience->bulletPoints() as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </section>
            @endif

            @if ($projects->isNotEmpty())
                <section>
                    <h2 class="cv-title">Proyek Pilihan</h2>
                    @foreach ($projects as $portfolio)
                        <article class="cv-entry">
                            <div class="cv-entry-head">
                                <span class="cv-entry-title">{{ $portfolio->title }}</span>
                                <span class="cv-entry-meta">{{ $portfolio->category }}</span>
                            </div>
                            @if ($portfolio->summary)
                                <p class="cv-project-desc">{{ $portfolio->summary }}</p>
                            @endif
                            @if ($portfolio->technologies || $portfolio->demo_url || $portfolio->repository_url)
                                <p class="cv-tags">
                                    {{ implode(' · ', $portfolio->technologies ?? []) }}
                                    @if ($portfolio->demo_url || $portfolio->repository_url)
                                        @if ($portfolio->technologies) &nbsp;|&nbsp; @endif<b>{{ $displayUrl($portfolio->demo_url ?: $portfolio->repository_url) }}</b>
                                    @endif
                                </p>
                            @endif
                        </article>
                    @endforeach
                </section>
            @endif
        </div>

        <aside class="cv-side">
            @if ($skillGroups->isNotEmpty())
                <section>
                    <h2 class="cv-title">Keahlian</h2>
                    @foreach ($skillGroups as $category => $skills)
                        <div class="cv-skill-group">
                            <p class="cv-skill-category">{{ $category }}</p>
                            @foreach ($skills as $skill)
                                <div class="cv-skill">
                                    <div class="cv-skill-row"><span>{{ $skill->name }}</span><span>{{ $skill->levelLabel() }}</span></div>
                                    <div class="cv-bar"><i style="width: {{ $skill->proficiency }}%"></i></div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </section>
            @endif

            @if ($educations->isNotEmpty())
                <section>
                    <h2 class="cv-title">Pendidikan</h2>
                    @foreach ($educations as $education)
                        <div class="cv-entry">
                            <p class="cv-entry-title">{{ $education->degree }}</p>
                            <p class="cv-side-text">{{ $education->institution }}</p>
                            <p class="cv-side-meta">{{ $education->start_year }} — {{ $education->end_year ?? 'Sekarang' }}</p>
                            @if ($education->description)
                                <p class="cv-side-meta">{{ $education->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </section>
            @endif


            @if ($certifications->isNotEmpty())
                <section>
                    <h2 class="cv-title">Sertifikasi</h2>
                    <ul class="cv-cert-list">
                        @foreach ($certifications as $certification)
                            <li>
                                <p class="cv-cert-name">{{ $certification->name }}</p>
                                <p class="cv-side-meta">{{ $certification->issuer }}@if ($certification->year) · {{ $certification->year }}@endif</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</div>

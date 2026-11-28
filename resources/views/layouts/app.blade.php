@php
    // Section anchors must stay absolute so they also work from /cv.
    $homeUrl = route('home');
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio — Aulia Putri Nur Kurniawan, S.Tr.Kes. | Promotor Kesehatan')</title>
    <meta name="description" content="@yield('description', 'Portofolio akademik & profesional Aulia Putri Nur Kurniawan, S.Tr.Kes. — Praktisi Promosi Kesehatan dan Ilmu Perilaku lulusan Poltekkes Kemenkes Bandung.')">

    {{-- Google Fonts: Archivo (display) + Plus Jakarta Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#1E2838">

    {{-- Reveal animations only hide content when JS is available. --}}
    <script>
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-100 text-[#1E293B] font-sans antialiased selection:bg-brand-600 selection:text-white">

    {{-- Scroll progress --}}
    <div class="scroll-progress" aria-hidden="true"></div>

    {{-- ================= NAVBAR ================= --}}
    <header class="sticky top-0 z-50 bg-cream-100/90 backdrop-blur-md border-b border-cream-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px] lg:h-20 gap-4">

                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl bg-navy-800 text-white font-display font-extrabold text-[13px] tracking-tight transition-colors duration-300 group-hover:bg-brand-600">
                        AP
                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-brand-600 ring-2 ring-cream-100 transition-colors duration-300 group-hover:bg-navy-800"></span>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-[15px] lg:text-base font-extrabold uppercase tracking-[0.12em] text-navy-900">
                            Portofolio
                        </span>
                        <span class="mt-1.5 text-[9px] font-bold uppercase tracking-[0.2em] text-slate-600">
                            Aulia Putri N. K.
                        </span>
                    </span>
                </a>

                {{-- Desktop nav --}}
                <nav class="hidden lg:flex items-center gap-1 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-600">
                    <a href="{{ $homeUrl }}#tentang" class="nav-link">Tentang</a>
                    <a href="{{ $homeUrl }}#keahlian" class="nav-link">Keahlian</a>
                    <a href="{{ $homeUrl }}#pengalaman" class="nav-link">Pengalaman</a>
                    <a href="{{ $homeUrl }}#karya" class="nav-link">Karya</a>
                    <a href="{{ $homeUrl }}#galeri" class="nav-link">Galeri</a>
                    <a href="{{ route('cv.show') }}"
                       class="nav-link {{ request()->routeIs('cv.*') ? 'bg-white text-navy-900' : '' }}"
                       @if (request()->routeIs('cv.*')) aria-current="page" @endif>CV</a>
                </nav>

                {{-- Actions --}}
                <div class="flex items-center gap-2.5">
                    <a href="{{ $homeUrl }}#kontak"
                       class="hidden sm:inline-flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md">
                        <span>Hubungi Saya</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                        </svg>
                    </a>

                    <button type="button"
                            data-menu-toggle
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-cream-300 bg-white/70 text-navy-900 transition hover:bg-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path data-menu-icon="open" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                            <path data-menu-icon="close" class="hidden" stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile menu --}}
            <div id="mobile-menu" class="hidden lg:hidden border-t border-cream-300 py-3">
                <nav class="flex flex-col text-sm font-semibold text-slate-700">
                    <a href="{{ $homeUrl }}#tentang" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Tentang</a>
                    <a href="{{ $homeUrl }}#keahlian" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Keahlian</a>
                    <a href="{{ $homeUrl }}#pengalaman" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Pengalaman</a>
                    <a href="{{ $homeUrl }}#karya" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Karya</a>
                    <a href="{{ $homeUrl }}#galeri" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Galeri</a>
                    <a href="{{ route('cv.show') }}" class="rounded-xl px-3 py-2.5 transition hover:bg-white">Curriculum Vitae</a>
                    <a href="{{ $homeUrl }}#kontak" class="mt-2 rounded-xl bg-brand-600 px-3 py-3 text-center text-[11px] font-extrabold uppercase tracking-[0.14em] text-white">
                        Hubungi Saya
                    </a>
                </nav>
            </div>
        </div>
    </header>

    {{-- ================= MAIN ================= --}}
    <main>
        @yield('content')
    </main>

    {{-- ================= LIGHTBOX ================= --}}
    <div data-lightbox
         class="fixed inset-0 z-[70] hidden items-center justify-center bg-navy-950/90 p-4 backdrop-blur-sm sm:p-8"
         role="dialog"
         aria-modal="true"
         aria-label="Pratinjau karya desain">
        <button type="button"
                data-lightbox-close
                class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition hover:bg-white/20 sm:right-6 sm:top-6"
                aria-label="Tutup pratinjau">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>

        <figure class="flex max-h-full w-full max-w-4xl flex-col items-center gap-3">
            <img data-lightbox-image
                 src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                 alt=""
                 class="max-h-[78vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
            <figcaption data-lightbox-caption
                        class="text-center text-[10px] font-extrabold uppercase tracking-[0.18em] text-white/80"></figcaption>
        </figure>
    </div>

    {{-- ================= FOOTER ================= --}}
    <footer class="mt-20 bg-navy-800 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 gap-12 border-b border-white/10 pb-14 md:grid-cols-12">

                {{-- Brand --}}
                <div class="md:col-span-5 space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-600 font-display text-sm font-extrabold text-white">
                            AP
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="font-display text-lg font-extrabold uppercase tracking-[0.1em] text-white">
                                Portofolio
                            </span>
                            <span class="mt-1.5 text-[9px] font-bold uppercase tracking-[0.2em] text-slate-400">
                                Academic &amp; Professional 2026
                            </span>
                        </span>
                    </div>
                    <p class="max-w-md text-sm leading-relaxed text-slate-400">
                        {{ $profile['name'] }} — {{ $profile['summary'] }}
                    </p>
                    <div class="flex items-center gap-2.5 pt-1">
                        <a href="mailto:{{ $profile['email'] }}" class="footer-icon" title="Email" aria-label="Email">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </a>
                        <a href="{{ $profile['phone_link'] }}" class="footer-icon" title="Telepon" aria-label="Telepon">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.6a1 1 0 01.97.76l1.1 4.4a1 1 0 01-.29.98l-1.6 1.6a14 14 0 006.48 6.48l1.6-1.6a1 1 0 01.98-.29l4.4 1.1a1 1 0 01.76.97V19a2 2 0 01-2 2h-1C9.6 21 3 14.4 3 6V5z"/>
                            </svg>
                        </a>
                        <a href="{{ $profile['whatsapp'] }}" target="_blank" rel="noopener" class="footer-icon" title="WhatsApp" aria-label="WhatsApp">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.02L7.55 18.84L4.42 19.66L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                            </svg>
                        </a>
                        <a href="{{ $homeUrl }}#kontak" class="footer-icon" title="Formulir" aria-label="Formulir pesan">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12a9 9 0 11-4.2-7.6L21 3v9z"/>
                            </svg>
                        </a>
                        <a href="{{ route('cv.download') }}" class="footer-icon" title="Unduh CV (PDF)" aria-label="Unduh CV dalam format PDF">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7V3zM14 3v5h5M12 11v6m0 0l2.5-2.5M12 17l-2.5-2.5"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Navigation --}}
                <div class="md:col-span-3 space-y-4">
                    <h2 class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white">Navigasi</h2>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ $homeUrl }}#tentang" class="footer-link">Tentang</a></li>
                        <li><a href="{{ $homeUrl }}#keahlian" class="footer-link">Keahlian</a></li>
                        <li><a href="{{ $homeUrl }}#pengalaman" class="footer-link">Pengalaman</a></li>
                        <li><a href="{{ $homeUrl }}#karya" class="footer-link">Karya &amp; Media</a></li>
                        <li><a href="{{ $homeUrl }}#galeri" class="footer-link">Galeri</a></li>
                        <li><a href="{{ route('cv.show') }}" class="footer-link">Curriculum Vitae</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div class="md:col-span-4 space-y-4">
                    <h2 class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white">Kontak &amp; Pendidikan</h2>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                            <span>{{ $profile['institution'] }} — {{ $profile['degree_title'] }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                            <span>Pengalaman di Dinas Kesehatan, RSU Bandung Kiwari &amp; Puskesmas</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                            <span>{{ $profile['location'] }}, Indonesia</span>
                        </li>
                    </ul>
                    <div class="space-y-1.5 pt-1">
                        <a href="mailto:{{ $profile['email'] }}" class="flex max-w-full items-center gap-2 text-[11px] font-bold uppercase tracking-[0.08em] text-white transition hover:text-brand-500">
                            <span class="break-all">{{ $profile['email'] }}</span>
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                            </svg>
                        </a>
                        <a href="{{ $profile['phone_link'] }}" class="flex max-w-full items-center gap-2 text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400 transition hover:text-brand-500">
                            <span>{{ $profile['phone'] }}</span>
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-8 text-[11px] text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Angga Nugraha S. Seluruh hak cipta dilindungi.</p>
                <p class="font-bold uppercase tracking-[0.18em] text-slate-400">
                    Curated Health Promotion Portfolio 2026
                </p>
            </div>
        </div>
    </footer>

</body>
</html>

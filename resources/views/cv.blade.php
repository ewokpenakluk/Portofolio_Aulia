@extends('layouts.app')

@section('title', 'Curriculum Vitae — Aulia Putri Nur Kurniawan, S.Tr.Kes.')
@section('description', 'Lihat dan unduh CV Aulia Putri Nur Kurniawan, S.Tr.Kes. — Sarjana Terapan Promosi Kesehatan, Poltekkes Kemenkes Bandung.')

@section('content')

    <section class="pt-7 sm:pt-10 lg:pt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2.5 text-[9px] font-extrabold uppercase tracking-[0.2em]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="text-slate-500 transition hover:text-brand-700">Portofolio</a>
                <svg class="h-3 w-3 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-navy-900" aria-current="page">Curriculum Vitae</span>
            </nav>

            {{-- Header --}}
            <div class="mt-7 grid grid-cols-1 gap-9 border-b border-cream-300 pb-10 lg:grid-cols-12 lg:items-end lg:gap-10">

                <div class="lg:col-span-7" data-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full bg-navy-800 px-3.5 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.18em] text-white">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                        Dokumen Resmi
                    </span>

                    <h1 class="display-xl mt-5 text-[2.7rem] leading-[0.9] text-navy-900 sm:text-6xl lg:text-[4.4rem]">
                        Curriculum
                        <span class="mt-1 block text-brand-600">Vitae</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-[14px] leading-relaxed text-slate-600">
                        Dokumen lengkap berisi profil, riwayat pendidikan, pengalaman praktik, organisasi, dan keterampilan
                        <span class="font-semibold text-navy-900">{{ $profile['short_name'] }}</span>.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-x-2 gap-y-1.5 text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                        <span>Profil</span>
                        <span aria-hidden="true" class="text-cream-300">&middot;</span>
                        <span>Pendidikan</span>
                        <span aria-hidden="true" class="text-cream-300">&middot;</span>
                        <span>Pengalaman</span>
                        <span aria-hidden="true" class="text-cream-300">&middot;</span>
                        <span>Organisasi</span>
                        <span aria-hidden="true" class="text-cream-300">&middot;</span>
                        <span>Keterampilan</span>
                    </div>
                </div>

                <div class="lg:col-span-5" data-reveal style="--reveal-delay: 120ms">

                    {{-- Document metadata --}}
                    <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-cream-300 bg-cream-300">
                        <div class="bg-white px-4 py-3.5">
                            <dt class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-500">Format</dt>
                            <dd class="mt-1 font-display text-[15px] font-extrabold uppercase tracking-tight text-navy-900">PDF</dd>
                        </div>
                        <div class="bg-white px-4 py-3.5">
                            <dt class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-500">Halaman</dt>
                            <dd class="mt-1 font-display text-[15px] font-extrabold uppercase tracking-tight text-navy-900">{{ $cv['pages'] }}</dd>
                        </div>
                        <div class="bg-white px-4 py-3.5">
                            <dt class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-500">Ukuran</dt>
                            <dd class="mt-1 font-display text-[15px] font-extrabold uppercase tracking-tight text-navy-900">{{ $cvSize ?? '—' }}</dd>
                        </div>
                        <div class="bg-white px-4 py-3.5">
                            <dt class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-500">Diperbarui</dt>
                            <dd class="mt-1 font-display text-[15px] font-extrabold uppercase tracking-tight text-navy-900">{{ $updatedAt }}</dd>
                        </div>
                    </dl>

                    {{-- Actions --}}
                    <div class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                        <a href="{{ route('cv.download') }}"
                           class="group inline-flex flex-1 items-center justify-center gap-2.5 rounded-full bg-brand-600 px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md">
                            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l4-4m-4 4l-4-4M5 19h14"/>
                            </svg>
                            <span>Unduh CV</span>
                        </a>

                        <a href="{{ $cvUrl }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center justify-center gap-2.5 rounded-full border border-cream-300 bg-white px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800 hover:bg-navy-800 hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                            </svg>
                            <span>Tab Baru</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Preview --}}
    <section class="pt-10 sm:pt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-brand-700">Pratinjau</div>
                    <h2 class="display-md mt-2 text-2xl text-navy-900 sm:text-3xl">Lihat Dokumen</h2>
                </div>
                <span class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-500">
                    {{ $cv['pages'] }} Halaman &middot; Ukuran A4
                </span>
            </div>

            <div class="mt-5 overflow-hidden rounded-[1.6rem] border border-cream-300 bg-white shadow-[0_30px_60px_-40px_rgba(30,40,56,0.55)]" data-reveal>

                {{-- Viewer chrome --}}
                <div class="flex items-center justify-between gap-3 border-b border-cream-300 bg-cream-50 px-4 py-3 sm:px-5">
                    <span class="inline-flex min-w-0 items-center gap-2">
                        <svg class="h-3.5 w-3.5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7V3zM14 3v5h5"/>
                        </svg>
                        <span class="truncate text-[10px] font-bold uppercase tracking-[0.12em] text-slate-600">{{ $cv['filename'] }}</span>
                    </span>
                    <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-500 ring-1 ring-cream-300">PDF</span>
                </div>

                @if ($cvExists)
                    {{-- Desktop: embedded viewer --}}
                    <div class="hidden bg-cream-200 md:block">
                        <iframe src="{{ $cvUrl }}#page=1&view=FitH&toolbar=1&navpanes=0"
                                title="Pratinjau Curriculum Vitae {{ $profile['name'] }}"
                                class="h-[78vh] min-h-[620px] w-full"
                                loading="lazy"></iframe>
                    </div>

                    {{-- Mobile: iframes render poorly on phones, offer a direct open instead --}}
                    <div class="bg-cream-100 px-6 py-12 text-center md:hidden">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-sm ring-1 ring-cream-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7V3zM14 3v5h5"/>
                            </svg>
                        </span>
                        <p class="mt-4 text-[13px] leading-relaxed text-slate-600">
                            Pratinjau di dalam halaman tidak didukung penuh di browser ponsel.<br class="hidden sm:block">
                            Buka dokumennya langsung, atau unduh untuk dibaca offline.
                        </p>
                        <div class="mt-5 flex flex-col justify-center gap-2.5 sm:flex-row">
                            <a href="{{ $cvUrl }}"
                               target="_blank"
                               rel="noopener"
                               class="inline-flex items-center justify-center gap-2 rounded-full bg-navy-800 px-5 py-3 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white transition hover:bg-navy-900">
                                Buka PDF
                            </a>
                            <a href="{{ route('cv.download') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-full border border-cream-300 bg-white px-5 py-3 text-[10px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800">
                                Unduh CV
                            </a>
                        </div>
                    </div>
                @else
                    <div class="bg-cream-100 px-6 py-14 text-center">
                        <p class="text-[13px] font-semibold text-navy-900">Dokumen belum tersedia.</p>
                        <p class="mx-auto mt-2 max-w-md text-[12.5px] leading-relaxed text-slate-600">
                            Berkas CV belum diunggah ke server. Silakan hubungi pemilik portofolio melalui halaman kontak.
                        </p>
                        <a href="{{ route('home') }}#kontak"
                           class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-600 px-5 py-3 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white transition hover:bg-brand-700">
                            Hubungi Saya
                        </a>
                    </div>
                @endif
            </div>

            <p class="mt-3 flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-500">
                <svg class="h-3.5 w-3.5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01M12 3l9 16H3l9-16z"/>
                </svg>
                Pratinjau memakai penampil PDF bawaan browser.
            </p>
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="pt-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 rounded-[1.6rem] border border-cream-300 bg-white px-6 py-7 sm:flex-row sm:items-center sm:px-8" data-reveal>
                <div>
                    <div class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-brand-700">Tertarik bekerja sama?</div>
                    <p class="mt-2 max-w-lg text-[13px] leading-relaxed text-slate-600">
                        Butuh versi cetak, dokumen pendukung, atau ingin berdiskusi lebih lanjut? Silakan hubungi langsung.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('home') }}#kontak"
                       class="inline-flex items-center gap-2 rounded-full bg-navy-800 px-5 py-3 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white transition hover:bg-navy-900">
                        Hubungi Saya
                    </a>
                    <a href="mailto:{{ $profile['email'] }}?subject={{ rawurlencode('Kerja Sama — Portofolio') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-cream-300 bg-white px-5 py-3 text-[10px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800">
                        Email
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

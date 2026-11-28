@php
    $waLink = $profile['whatsapp'];
@endphp

<section id="profil" class="relative pt-6 sm:pt-10 lg:pt-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Top ribbon --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-cream-300 pb-4">
            <span class="inline-flex items-center gap-2 rounded-full bg-navy-800 px-3.5 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.18em] text-white">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                Portofolio Akademik &amp; Profesional
            </span>
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600">
                Edisi 2026 &middot; {{ $profile['location'] }}
            </span>
        </div>

        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-8">

            {{-- Portrait --}}
            <div class="order-2 lg:order-1 lg:col-span-5" data-reveal>
                <div class="relative mx-auto w-full max-w-[23rem] lg:max-w-none">

                    {{-- Offset frame --}}
                    <div class="absolute -inset-2.5 -rotate-2 rounded-[2rem] border border-cream-300 bg-cream-200/70" aria-hidden="true"></div>

                    <div class="relative overflow-hidden rounded-[1.6rem] border border-cream-300 bg-cream-200 shadow-[0_30px_60px_-40px_rgba(30,40,56,0.6)]">
                        <img src="{{ asset($profile['avatar']) }}"
                             alt="Potret {{ $profile['name'] }}"
                             class="h-[22rem] w-full object-cover object-top sm:h-[28rem] lg:h-[31rem]">

                        {{-- Availability --}}
                        <div class="absolute left-4 top-4">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-navy-900 shadow-sm backdrop-blur">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                                Open to Work
                            </span>
                        </div>

                        {{-- Bottom caption --}}
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950/90 via-navy-950/40 to-transparent p-5 pt-16">
                            <div class="flex items-end justify-between gap-3">
                                <div>
                                    <div class="font-display text-base font-extrabold uppercase leading-tight tracking-tight text-white">
                                        {{ $profile['short_name'] }}
                                    </div>
                                    <div class="mt-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-white/70">
                                        Promosi Kesehatan
                                    </div>
                                </div>
                                <a href="{{ route('cv.show') }}"
                                   class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.12em] text-white backdrop-blur transition hover:bg-white/25"
                                   title="Lihat Curriculum Vitae">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $profile['verified_badge'] }}
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Floating GPA badge --}}
                    <div class="absolute -right-3 -top-5 hidden rounded-2xl border border-cream-300 bg-white px-4 py-3 shadow-lg sm:block lg:-right-5">
                        <div class="font-display text-2xl font-extrabold leading-none text-brand-600">{{ $profile['gpa'] }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.14em] text-slate-600">IPK Kelulusan</div>
                    </div>
                </div>
            </div>

            {{-- Copy --}}
            <div class="order-1 space-y-6 lg:order-2 lg:col-span-7 lg:pl-6" data-reveal style="--reveal-delay: 120ms">

                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3.5 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-700">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.6 5.6 6.1.8-4.5 4.3 1.1 6.1-5.3-3-5.3 3 1.1-6.1L3.3 9.4l6.1-.8L12 3z"/>
                        </svg>
                        Health Promotion Portfolio
                    </span>

                    <h1 class="display-xl text-[3rem] leading-[0.9] text-navy-900 sm:text-6xl lg:text-[5rem]">
                        Portofolio
                        <span class="mt-1.5 block text-brand-600">Aulia Putri</span>
                    </h1>

                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <span class="font-display text-[13px] font-bold uppercase tracking-[0.12em] text-navy-900">
                            {{ $profile['name'] }}
                        </span>
                        <span class="rounded-full border border-cream-300 bg-white px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-600">
                            {{ $profile['class_year'] }}
                        </span>
                    </div>

                    <p class="max-w-xl text-[14px] leading-relaxed text-slate-600 sm:text-[15px]">
                        {{ $profile['summary'] }}
                    </p>
                </div>

                {{-- CTA --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#karya"
                       class="group inline-flex items-center gap-2.5 rounded-full bg-brand-600 px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md">
                        <span>Lihat Karya</span>
                        <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('cv.download') }}"
                       class="inline-flex items-center gap-2.5 rounded-full border border-cream-300 bg-white px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800 hover:bg-navy-800 hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l4-4m-4 4l-4-4M5 19h14"/>
                        </svg>
                        <span>Unduh CV</span>
                    </a>
                    <a href="{{ $waLink }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2.5 rounded-full border border-cream-300 bg-white px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800 hover:bg-navy-800 hover:text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.02L7.55 18.84L4.42 19.66L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                        </svg>
                        <span>Hubungi Saya</span>
                    </a>
                </div>

                {{-- Meta --}}
                <dl class="grid grid-cols-1 gap-x-6 gap-y-3 border-t border-cream-300 pt-5 text-[11px] sm:grid-cols-3">
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-slate-600">Institusi</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $profile['institution'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-slate-600">Program Studi</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $profile['degree_title'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-bold uppercase tracking-[0.14em] text-slate-600">Domisili</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $profile['location'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

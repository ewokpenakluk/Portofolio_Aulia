<section id="tentang" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="01"
            eyebrow="Tentang & Pendidikan"
            title="Latar Belakang<br><span class='text-brand-600'>Akademik</span>"
            description="Fondasi keilmuan promosi kesehatan yang dipadukan dengan praktik lapangan di dinas kesehatan, rumah sakit, dan puskesmas."
            data-reveal
        />

        <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">

            {{-- Education detail --}}
            <div class="lg:col-span-7" data-reveal>
                <div class="h-full rounded-3xl border border-cream-300 bg-white p-6 sm:p-8">

                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-brand-700">
                                {{ $education['period'] }}
                            </div>
                            <h3 class="mt-2 font-display text-lg font-extrabold uppercase leading-snug tracking-tight text-navy-900 sm:text-xl">
                                {{ $education['institution'] }}
                            </h3>
                            <p class="mt-1.5 text-[13px] font-semibold text-slate-600">
                                {{ $education['program'] }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-cream-300 bg-cream-100 px-4 py-3 text-center">
                            <div class="font-display text-2xl font-extrabold leading-none text-navy-900">{{ $education['gpa'] }}</div>
                            <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.14em] text-slate-600">IPK</div>
                        </div>
                    </div>

                    {{-- Thesis --}}
                    <div class="mt-6 rounded-2xl border border-brand-200 bg-brand-50 p-5">
                        <div class="flex items-center gap-2 text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-700">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Skripsi
                        </div>
                        <p class="mt-2 text-[13px] font-semibold leading-relaxed text-navy-900">
                            {{ $education['thesis'] }}
                        </p>
                    </div>

                    {{-- Coursework --}}
                    <div class="mt-6">
                        <div class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-600">
                            Mata Kuliah Kunci
                        </div>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($education['courses'] as $course)
                                <span class="rounded-lg border border-cream-300 bg-cream-50 px-2.5 py-1 text-[10.5px] font-semibold text-slate-600">
                                    {{ $course }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Visual --}}
            <div class="lg:col-span-5" data-reveal style="--reveal-delay: 120ms">
                <div class="flex h-full flex-col gap-4">

                    {{-- Photo shown at its natural ratio: no cropping, no zoom --}}
                    <div class="relative overflow-hidden rounded-3xl border border-cream-300 bg-cream-200">
                        <img src="{{ asset($education['image']) }}"
                             alt="{{ $education['image_alt'] ?? 'Dokumentasi kegiatan promosi kesehatan' }}"
                             width="495"
                             height="654"
                             loading="lazy"
                             class="block h-auto w-full">

                        <span class="absolute right-4 top-4 rounded-full bg-white/95 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.14em] text-navy-900 shadow-sm backdrop-blur">
                            Praktik Lapangan
                        </span>
                    </div>

                    <div class="relative flex-1 overflow-hidden rounded-3xl bg-navy-800 p-6 text-white">
                        <div class="absolute inset-0 dot-grid opacity-50" aria-hidden="true"></div>
                        <div class="relative space-y-3">
                            <div class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-500">
                                Fokus Keilmuan
                            </div>
                            <p class="text-[13px] leading-relaxed text-slate-300">
                                Promosi kesehatan, pemasaran sosial, advokasi, pemberdayaan masyarakat, hingga pengembangan media edukasi berbasis audiovisual.
                            </p>
                            <div class="flex items-center gap-2 pt-1 text-[10px] font-bold uppercase tracking-[0.14em] text-white/60">
                                <span class="h-px w-6 bg-brand-500"></span>
                                Poltekkes Kemenkes Bandung
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

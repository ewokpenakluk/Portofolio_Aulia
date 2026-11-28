<section id="organisasi" class="pt-16 sm:pt-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="04"
            eyebrow="Organisasi"
            title="Peran &amp; Kontribusi<br><span class='text-brand-600'>Organisasi</span>"
            description="Pengalaman memimpin tim kreatif dan mengelola administrasi organisasi selama masa studi."
            data-reveal
        />

        <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($organizations as $organization)
                <article class="group relative overflow-hidden rounded-3xl border border-cream-300 bg-white p-6 card-lift sm:p-7"
                         data-reveal
                         style="--reveal-delay: {{ $loop->index * 90 }}ms">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-700">
                                {{ $organization['period'] }}
                            </div>
                            <h3 class="mt-2 font-display text-base font-extrabold uppercase leading-snug tracking-tight text-navy-900">
                                {{ $organization['role'] }}
                            </h3>
                            <p class="mt-1.5 text-[12px] font-semibold leading-relaxed text-slate-600">
                                {{ $organization['org'] }}
                            </p>
                        </div>

                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cream-100 text-navy-900 transition-colors duration-300 group-hover:bg-navy-800 group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                    </div>

                    <ul class="mt-5 space-y-2.5 border-t border-cream-200 pt-5">
                        @foreach ($organization['points'] as $point)
                            <li class="flex items-start gap-2.5 text-[12.5px] leading-relaxed text-slate-600">
                                <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-brand-600"></span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

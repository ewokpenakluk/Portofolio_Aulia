<section id="pengalaman" class="mt-16 bg-navy-800 py-16 sm:mt-20 sm:py-20 lg:mt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="03"
            eyebrow="Pengalaman"
            title="Pengalaman Akademik<br><span class='text-brand-500'>&amp; Profesional</span>"
            description="Empat institusi tempat praktik langsung: dinas kesehatan, rumah sakit, dan dua puskesmas dengan fokus program yang berbeda."
            :dark="true"
            data-reveal
        />

        <div class="mt-10 space-y-5">
            @foreach ($experiences as $experience)
                <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04] backdrop-blur-sm transition-colors duration-300 hover:border-white/20"
                         data-reveal
                         style="--reveal-delay: {{ $loop->index * 60 }}ms">
                    <div class="grid grid-cols-1 lg:grid-cols-12">

                        {{-- Copy --}}
                        <div class="order-2 p-6 sm:p-8 lg:order-1 lg:col-span-7">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-display text-3xl font-extrabold leading-none text-white/45">
                                    {{ $experience['index'] }}
                                </span>
                                <span class="rounded-full bg-brand-600 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-[0.14em] text-white">
                                    {{ $experience['year'] }}
                                </span>
                                <span class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
                                    {{ $experience['division'] }}
                                </span>
                            </div>

                            <h3 class="mt-4 font-display text-lg font-extrabold uppercase leading-snug tracking-tight text-white sm:text-xl">
                                {{ $experience['role'] }}
                            </h3>
                            <p class="mt-1 text-[12px] font-bold uppercase tracking-[0.12em] text-brand-500">
                                {{ $experience['org'] }}
                            </p>

                            <p class="mt-4 max-w-2xl text-[13px] leading-relaxed text-slate-300">
                                {{ $experience['summary'] }}
                            </p>

                            <ul class="mt-4 space-y-2">
                                @foreach ($experience['points'] as $point)
                                    <li class="flex items-start gap-2.5 text-[12.5px] leading-relaxed text-slate-300">
                                        <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-brand-500"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-5 flex flex-wrap gap-1.5">
                                @foreach ($experience['tags'] as $tag)
                                    <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-semibold text-slate-300">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Media --}}
                        <div class="order-1 lg:order-2 lg:col-span-5">
                            <div class="aspect-[4/3] w-full overflow-hidden bg-navy-900 lg:aspect-auto lg:h-full">
                                <img src="{{ asset($experience['image']) }}"
                                     alt="{{ $experience['image_alt'] ?? 'Dokumentasi '.$experience['org'] }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover opacity-90"
                                     style="object-position: {{ $experience['image_position'] ?? 'center' }};">
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

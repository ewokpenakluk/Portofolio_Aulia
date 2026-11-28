<section id="karya" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="05"
            eyebrow="Karya & Media"
            title="Karya Pilihan<br><span class='text-brand-600'>Promosi Kesehatan</span>"
            description="Media edukasi dan program intervensi yang dirancang dari analisis kebutuhan sasaran hingga evaluasi."
            data-reveal
        >
            <x-slot:action>
                <a href="#galeri" class="inline-flex items-center gap-2 rounded-full border border-cream-300 bg-white px-4 py-2.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-navy-900 transition hover:border-navy-800 hover:bg-navy-800 hover:text-white">
                    Lihat Galeri
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </x-slot:action>
        </x-section-heading>

        <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($works as $work)
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-cream-300 bg-white card-lift"
                         data-reveal
                         style="--reveal-delay: {{ $loop->index * 80 }}ms">

                    <div class="relative overflow-hidden media-zoom">
                        <img src="{{ asset($work['image']) }}"
                             alt="{{ $work['title'] }}"
                             loading="lazy"
                             class="aspect-video w-full object-cover"
                             style="object-position: {{ $work['image_position'] ?? 'center' }};">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/55 via-transparent to-transparent"></div>
                        <span class="absolute left-3 top-3 rounded-full bg-brand-600 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-[0.12em] text-white">
                            {{ $work['badge'] }}
                        </span>
                        <span class="absolute right-3 top-3 rounded-full bg-white/95 px-2 py-0.5 text-[9px] font-extrabold tracking-[0.1em] text-navy-900 backdrop-blur">
                            {{ $work['year'] }}
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-600">
                            {{ $work['category'] }}
                        </div>
                        <h3 class="mt-2 font-display text-[13.5px] font-extrabold uppercase leading-snug tracking-tight text-navy-900 transition-colors duration-300 group-hover:text-brand-700">
                            {{ $work['title'] }}
                        </h3>
                        <p class="mt-2.5 flex-1 text-[11.5px] leading-relaxed text-slate-600">
                            {{ $work['desc'] }}
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-cream-200 pt-3">
                            <span class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-600">
                                {{ $work['outcome'] }}
                            </span>
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-cream-100 text-navy-900 transition-colors duration-300 group-hover:bg-brand-600 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

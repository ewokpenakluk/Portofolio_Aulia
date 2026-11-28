<section id="keahlian" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="02"
            eyebrow="Keahlian"
            title="Kompetensi &amp;<br><span class='text-brand-600'>Peralatan Kerja</span>"
            description="Kombinasi kemampuan administrasi, komunikasi publik, dan produksi media yang terbentuk dari praktik langsung di lapangan."
            data-reveal
        >
            <x-slot:action>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full border border-cream-300 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-600">Canva</span>
                    <span class="rounded-full border border-cream-300 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-600">CapCut</span>
                    <span class="rounded-full border border-cream-300 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-600">vMix</span>
                </div>
            </x-slot:action>
        </x-section-heading>

        <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">

            {{-- Skill groups --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-8">
                @foreach ($skillGroups as $group)
                    <div class="group rounded-3xl border border-cream-300 bg-white p-6 card-lift"
                         data-reveal
                         style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-navy-900 transition-colors duration-300 group-hover:bg-brand-600 group-hover:text-white">
                                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    @switch($group['icon'])
                                        @case('users')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            @break
                                        @case('sparkles')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                            @break
                                        @case('check')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            @break
                                        @default
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    @endswitch
                                </svg>
                            </span>
                            <h3 class="font-display text-[13px] font-extrabold uppercase tracking-[0.1em] text-navy-900">
                                {{ $group['title'] }}
                            </h3>
                        </div>

                        <ul class="mt-4 space-y-2">
                            @foreach ($group['items'] as $item)
                                <li class="flex items-start gap-2 text-[12px] leading-relaxed text-slate-600">
                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            {{-- Photo + highlight --}}
            <div class="mx-auto w-full max-w-sm space-y-4 lg:col-span-4 lg:mx-0 lg:max-w-none" data-reveal style="--reveal-delay: 100ms">
                <div class="relative overflow-hidden rounded-3xl border border-cream-300 bg-cream-200">
                    <img src="{{ asset($profile['avatar']) }}"
                         alt="Potret {{ $profile['name'] }}"
                         loading="lazy"
                         width="768"
                         height="1024"
                         class="aspect-[4/5] w-full object-cover"
                         style="object-position: center 28%;">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950/85 to-transparent p-4 pt-14">
                        <div class="font-display text-[11px] font-extrabold uppercase tracking-[0.16em] text-white">
                            Promosi Kesehatan
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-3xl bg-navy-800 p-6 text-white">
                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-brand-600/25 blur-2xl" aria-hidden="true"></div>
                    <div class="relative">
                        <div class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-500">
                            Siap Berkontribusi
                        </div>
                        <p class="mt-2 text-[12.5px] leading-relaxed text-slate-300">
                            PKRS &middot; Pelayanan &middot; Pemasaran &middot; Komunikasi
                        </p>
                        <a href="#kontak" class="mt-4 inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white transition hover:text-brand-500">
                            Kirim Pesan
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

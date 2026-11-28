<section id="kontak" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-navy-800 px-6 py-10 sm:px-10 sm:py-14 lg:px-14">

            {{-- Ambient accents --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-600/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-72 w-72 rounded-full bg-brand-500/10 blur-3xl" aria-hidden="true"></div>
            <div class="dot-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>

            <div class="relative grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">

                {{-- Left: thank you --}}
                <div class="lg:col-span-6" data-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.18em] text-white">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                        Mari Bekerja Sama
                    </span>

                    <h2 class="display-xl mt-5 text-[2.6rem] leading-[0.92] text-white sm:text-6xl">
                        Terima<br><span class="text-brand-500">Kasih</span>
                    </h2>

                    <p class="mt-5 max-w-lg text-[13.5px] leading-relaxed text-slate-300">
                        {{ $philosophy['quote'] }}
                    </p>

                    <p class="mt-4 max-w-lg text-[12.5px] leading-relaxed text-slate-400">
                        {{ $philosophy['collaboration'] }}
                    </p>

                    <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <a href="mailto:{{ $profile['email'] }}?subject={{ rawurlencode('Kerja Sama — Portofolio') }}"
                           class="group flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5 transition hover:border-white/25 hover:bg-white/10">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Email</span>
                                <span class="mt-0.5 block truncate text-[12px] font-semibold text-white">{{ $profile['email'] }}</span>
                            </span>
                        </a>

                        <a href="{{ $profile['phone_link'] }}"
                           class="group flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5 transition hover:border-white/25 hover:bg-white/10">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.6a1 1 0 01.97.76l1.1 4.4a1 1 0 01-.29.98l-1.6 1.6a14 14 0 006.48 6.48l1.6-1.6a1 1 0 01.98-.29l4.4 1.1a1 1 0 01.76.97V19a2 2 0 01-2 2h-1C9.6 21 3 14.4 3 6V5z"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Telepon</span>
                                <span class="mt-0.5 block truncate text-[12px] font-semibold text-white">{{ $profile['phone'] }}</span>
                            </span>
                        </a>

                        <a href="{{ $profile['whatsapp'] }}"
                           target="_blank"
                           rel="noopener"
                           class="group flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5 transition hover:border-white/25 hover:bg-white/10 sm:col-span-2">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.02L7.55 18.84L4.42 19.66L5.26 16.61L5.06 16.29C4.24 14.99 3.81 13.47 3.81 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">WhatsApp</span>
                                <span class="mt-0.5 block truncate text-[12px] font-semibold text-white">{{ $profile['phone'] }} — chat langsung</span>
                            </span>
                        </a>
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">
                        <svg class="h-3.5 w-3.5 text-brand-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        {{ $profile['location'] }}
                    </div>
                </div>

                {{-- Right: form --}}
                <div class="lg:col-span-6" data-reveal style="--reveal-delay: 120ms">
                    <div class="rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <div class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-brand-700">
                                    Formulir
                                </div>
                                <h3 class="mt-1.5 font-display text-lg font-extrabold uppercase tracking-tight text-navy-900">
                                    Kirim Pesan &amp; Kerja Sama
                                </h3>
                            </div>
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cream-100 text-navy-900">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12a9 9 0 11-4.2-7.6L21 3v9z"/>
                                </svg>
                            </span>
                        </div>

                        <form class="mt-6 space-y-3.5"
                              action="{{ route('contact.send') }}"
                              method="POST"
                              data-contact-form
                              novalidate>
                            @csrf
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="mb-1.5 block text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                                        Nama
                                    </label>
                                    <input id="contact-name"
                                           name="name"
                                           type="text"
                                           required
                                           autocomplete="name"
                                           placeholder="Nama lengkap"
                                           class="w-full rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-[12.5px] text-navy-900 placeholder:text-slate-400 focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/15">
                                </div>

                                <div>
                                    <label for="contact-email" class="mb-1.5 block text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                                        Email
                                    </label>
                                    <input id="contact-email"
                                           name="email"
                                           type="email"
                                           required
                                           autocomplete="email"
                                           placeholder="nama@email.com"
                                           class="w-full rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-[12.5px] text-navy-900 placeholder:text-slate-400 focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/15">
                                </div>
                            </div>

                            <div>
                                <label for="contact-subject" class="mb-1.5 block text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                                    Subjek
                                </label>
                                <input id="contact-subject"
                                       name="subject"
                                       type="text"
                                       placeholder="Contoh: Peluang PKRS"
                                       class="w-full rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-[12.5px] text-navy-900 placeholder:text-slate-400 focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/15">
                            </div>

                            <div>
                                <label for="contact-message" class="mb-1.5 block text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                                    Pesan
                                </label>
                                <textarea id="contact-message"
                                          name="message"
                                          rows="4"
                                          required
                                          placeholder="Tuliskan pesan atau peluang kerja sama…"
                                          class="w-full resize-none rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-[12.5px] text-navy-900 placeholder:text-slate-400 focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/15"></textarea>
                            </div>

                            <button type="submit"
                                    data-contact-submit
                                    class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl bg-brand-600 px-6 py-3.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-70">
                                <span data-contact-submit-label>Kirim Pesan</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>

                            <p class="text-center text-[10px] leading-relaxed text-slate-600">
                                Pesan dikirim langsung ke email Aulia.
                            </p>

                            <p data-contact-status
                               role="status"
                               aria-live="polite"
                               class="hidden rounded-xl border px-3.5 py-2.5 text-[11px] font-semibold"></p>

                            @if (session('contact_sent'))
                                <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-[11px] font-semibold text-emerald-800">
                                    {{ session('contact_sent') }}
                                </p>
                            @endif

                            @error('message')
                                <p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[11px] font-semibold text-rose-800">
                                    {{ $message }}
                                </p>
                            @enderror
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

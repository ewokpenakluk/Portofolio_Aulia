<section id="galeri" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="06"
            eyebrow="Galeri"
            title="Dokumentasi &amp;<br><span class='text-brand-600'>Media Edukasi</span>"
            description="Cuplikan kegiatan lapangan serta media edukasi kesehatan yang diproduksi selama praktik."
            data-reveal
        />

        {{-- Photo strip --}}
        <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($gallery as $item)
                <figure class="group relative overflow-hidden rounded-2xl border border-cream-300 bg-cream-200 media-zoom"
                        data-reveal
                        style="--reveal-delay: {{ $loop->index * 70 }}ms">
                    <img src="{{ asset($item['image']) }}"
                         alt="{{ $item['label'] }}"
                         loading="lazy"
                         class="h-36 w-full object-cover sm:h-44">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-950/85 to-transparent p-3.5 pt-10">
                        <div class="font-display text-[10px] font-extrabold uppercase tracking-[0.12em] text-white">
                            {{ $item['label'] }}
                        </div>
                        <div class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60">
                            {{ $item['meta'] }}
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

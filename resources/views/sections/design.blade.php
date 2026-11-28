@php
    $categories = collect($designGallery)->pluck('category')->unique()->values();
    $total = count($designGallery);
@endphp

<section id="desain" class="pt-16 sm:pt-20 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <x-section-heading
            number="07"
            eyebrow="Karya Desain"
            title="Karya Desain<br><span class='text-brand-600'>Grafis &amp; Media</span>"
            description="Materi edukasi visual yang dirancang untuk kegiatan penyuluhan, kampanye kesehatan, dan publikasi program — mulai dari poster, leaflet, banner digital, hingga media cetak."
            data-reveal
        >
            <x-slot:action>
                <div class="flex flex-wrap gap-2">
                    @foreach ($categories as $category)
                        <span class="rounded-full border border-cream-300 bg-white px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-600">
                            {{ $category }}
                        </span>
                    @endforeach
                </div>
            </x-slot:action>
        </x-section-heading>

        {{-- Toolbar --}}
        <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-y border-cream-300 py-3">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-600">
                {{ str_pad((string) $total, 2, '0', STR_PAD_LEFT) }} Karya
            </span>
            <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                <svg class="h-3.5 w-3.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                </svg>
                Klik untuk melihat versi besar
            </span>
        </div>

        {{-- Uniform stage per card keeps the grid aligned; artwork is never cropped. --}}
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($designGallery as $item)
                <x-design-card
                    :title="$item['title']"
                    :category="$item['category']"
                    :image="$item['image']"
                    :alt="$item['alt']"
                    :width="$item['width']"
                    :height="$item['height']"
                    :index="$loop->index"
                    data-reveal
                    style="--reveal-delay: {{ ($loop->index % 4) * 60 }}ms"
                />
            @endforeach
        </div>
    </div>
</section>

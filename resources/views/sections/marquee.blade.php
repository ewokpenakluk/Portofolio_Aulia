@php
    $ribbonItems = [
        'Promosi Kesehatan',
        'PKRS',
        'Media Edukasi',
        'Pemberdayaan Masyarakat',
        'Video Animasi',
        'Podcast',
        'Canva',
        'CapCut',
        'Advokasi Kesehatan',
        'PRECEDE-PROCEED',
        'Public Speaking',
        'Monitoring & Evaluasi',
    ];
@endphp

<section class="mt-14 sm:mt-16" aria-label="Bidang keahlian">
    <div class="border-y border-cream-300 bg-navy-800 py-4">
        <div class="marquee-band">
            <div class="marquee-row" style="--marquee-duration: 46s;">
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($ribbonItems as $item)
                        <span class="flex items-center gap-4 whitespace-nowrap px-5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-white/85">
                            {{ $item }}
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500" aria-hidden="true"></span>
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>
</section>

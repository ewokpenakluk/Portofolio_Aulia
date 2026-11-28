@props([
    'title' => null,
    'category' => null,
    'image' => null,
    'alt' => null,
    'width' => null,
    'height' => null,
    'index' => 0,
])

@php
    // Every card uses the same square stage so the grid stays aligned, while
    // the artwork keeps its natural ratio inside it and is never cropped.
    $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
@endphp

<figure {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-2xl border border-cream-300 bg-white card-lift']) }}>

    <button type="button"
            class="relative block w-full cursor-zoom-in overflow-hidden bg-cream-200"
            data-lightbox-trigger
            data-lightbox-src="{{ asset($image) }}"
            data-lightbox-caption="{{ $title }} — {{ $category }}"
            aria-label="Perbesar {{ $title }}">
        <div class="flex aspect-square w-full items-center justify-center p-3.5 sm:p-4">
            <img src="{{ asset($image) }}"
                 alt="{{ $alt ?? $title }}"
                 @if ($width) width="{{ $width }}" @endif
                 @if ($height) height="{{ $height }}" @endif
                 loading="lazy"
                 decoding="async"
                 class="h-auto w-auto max-h-full max-w-full object-contain shadow-[0_12px_28px_-14px_rgba(30,40,56,0.45)] ring-1 ring-navy-900/10 transition-transform duration-500 ease-out group-hover:scale-[1.03]">
        </div>

        {{-- Index chip --}}
        <span class="pointer-events-none absolute left-2.5 top-2.5 inline-flex h-5 min-w-5 items-center justify-center rounded-md bg-white/90 px-1.5 font-display text-[9px] font-extrabold tabular-nums leading-none text-slate-600 shadow-sm ring-1 ring-cream-300">
            {{ $number }}
        </span>

        {{-- Hover affordance --}}
        <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-navy-950/0 transition-colors duration-300 group-hover:bg-navy-950/40">
            <span class="inline-flex translate-y-1.5 items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-navy-900 opacity-0 shadow-sm transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                </svg>
                Perbesar
            </span>
        </span>
    </button>

    <figcaption class="flex flex-1 items-start justify-between gap-2 border-t border-cream-200 px-3.5 py-3">
        <div class="min-w-0">
            <div class="font-display text-[10.5px] font-extrabold uppercase leading-snug tracking-[0.08em] text-navy-900">
                {{ $title }}
            </div>
            <div class="mt-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-500">
                {{ $category }}
            </div>
        </div>
        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-cream-300 transition-colors duration-300 group-hover:text-brand-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
        </svg>
    </figcaption>
</figure>

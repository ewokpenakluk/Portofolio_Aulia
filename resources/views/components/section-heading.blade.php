@props([
    'number' => null,
    'eyebrow' => null,
    'title' => null,
    'description' => null,
    'dark' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-5 border-b pb-8 sm:flex-row sm:items-end sm:justify-between ' . ($dark ? 'border-white/10' : 'border-cream-300')]) }}>
    <div class="space-y-3">
        @if ($eyebrow)
            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.18em] {{ $dark ? 'bg-white/10 text-white' : 'bg-brand-600 text-white' }}">
                @if ($number)
                    <span>{{ $number }}</span>
                    <span class="h-2.5 w-px {{ $dark ? 'bg-white/30' : 'bg-white/40' }}"></span>
                @endif
                {{ $eyebrow }}
            </span>
        @endif

        @if ($title)
            <h2 class="display-md text-2xl sm:text-3xl lg:text-[2.35rem] {{ $dark ? 'text-white' : 'text-navy-900' }}">
                {!! $title !!}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-2xl text-[13px] leading-relaxed {{ $dark ? 'text-slate-300' : 'text-slate-600' }}">
                {{ $description }}
            </p>
        @endif
    </div>

    @isset($action)
        <div class="shrink-0">{{ $action }}</div>
    @endisset
</div>

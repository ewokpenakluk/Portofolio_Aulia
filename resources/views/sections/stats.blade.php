<section class="pt-14 sm:pt-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="group relative overflow-hidden rounded-2xl border border-cream-300 bg-white p-5 card-lift"
                     data-reveal
                     style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-600">
                            {{ $stat['tag'] }}
                        </span>
                        @if ($stat['badge'])
                            <span class="rounded-full bg-brand-600 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-[0.12em] text-white">
                                {{ $stat['badge'] }}
                            </span>
                        @else
                            <span class="h-1.5 w-1.5 rounded-full bg-cream-300 transition-colors duration-300 group-hover:bg-brand-600"></span>
                        @endif
                    </div>

                    <div class="mt-3 font-display text-[2rem] font-extrabold leading-none tracking-tight {{ $stat['badge'] ? 'text-brand-600' : 'text-navy-900' }}">
                        {{ $stat['value'] }}
                    </div>

                    <div class="mt-2 text-[13px] font-bold text-navy-900">{{ $stat['label'] }}</div>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-600">{{ $stat['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

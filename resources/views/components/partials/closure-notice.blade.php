{{-- Leltár miatti zárva tartás – 2026. november 19. végéig (a leltár után még pár napig) látszik, utána magától eltűnik --}}
@if (now('Europe/Budapest')->lte(\Illuminate\Support\Carbon::parse('2026-11-19 23:59:59', 'Europe/Budapest')))
    @php($closureNotice = '2026. november 16-án, hétfőn leltár miatt zárva tartunk.')
    <div class="col-span-full overflow-hidden bg-sarga py-2 text-lg font-bold text-[#434B58]" role="status">
        <p class="sr-only">{{ $closureNotice }}</p>
        <div class="flex w-max animate-marquee motion-reduce:animate-none" aria-hidden="true">
            @foreach (range(1, 2) as $half)
                <div class="flex shrink-0">
                    @foreach (range(1, 4) as $repeat)
                        <span class="px-12 whitespace-nowrap">{{ $closureNotice }}</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endif

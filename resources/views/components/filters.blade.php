@php
    // ?price_min[]=1 (array) diabaikan: hanya angka biasa yang dipakai
    $fMin = is_string(request('price_min')) && ctype_digit(request('price_min')) ? (int) request('price_min') : null;
    $fMax = is_string(request('price_max')) && ctype_digit(request('price_max')) ? (int) request('price_max') : null;
    $rp = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
    $range =
        $fMin !== null && $fMax !== null
            ? $rp($fMin) . ' - ' . $rp($fMax)
            : ($fMin !== null
                ? '≥ ' . $rp($fMin)
                : ($fMax !== null
                    ? '≤ ' . $rp($fMax)
                    : null));
@endphp
<div class="flex flex-wrap items-center justify-between gap-3 border-y border-line py-3">
    <div class="relative flex flex-wrap items-center gap-2">
        <button type="button" data-sheet="priceSheet" aria-expanded="false" aria-controls="priceSheet"
            class="mv-chip {{ $range ? 'is-on' : '' }}">
            <i class="bi bi-sliders" aria-hidden="true"></i>{{ __('site.listing.price') }}
        </button>
        @if ($range)
            <a href="{{ route(request()->route()->getName()) }}" class="mv-chip"
                aria-label="{{ __('site.listing.reset') }}">
                {{ $range }} <i class="bi bi-x-lg text-xs" aria-hidden="true"></i>
            </a>
        @endif

        {{-- Bottom sheet di mobile, popover di desktop --}}
        <div id="priceSheet" class="mv-sheet" role="dialog" aria-label="{{ __('site.listing.price_filter_title') }}">
            <div class="flex items-center justify-between mb-4">
                <h2 class="mv-display text-3xl">{{ __('site.listing.price_filter_title') }}</h2>
                <button type="button" data-sheet-close aria-label="{{ __('site.listing.close_price_filter') }}"
                    class="mv-iconbtn text-black! hover:bg-black/5! text-2xl! md:hidden">
                    <i class="bi bi-x" aria-hidden="true"></i>
                </button>
            </div>
            @include('components/price-filter-form')
        </div>
    </div>

    <p class="text-sm font-semibold">
        {!! __('site.listing.products_count', [
            'count' => '<span data-count="' . $products->total() . '">' . $products->total() . '</span>',
        ]) !!}
    </p>
</div>
<div id="sheetBackdrop" class="mv-backdrop md:hidden" style="z-index:75" data-sheet-close></div>

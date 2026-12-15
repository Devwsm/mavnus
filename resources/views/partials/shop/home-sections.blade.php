@php
    $clothesCount = $clothesCount ?? $clothesProducts->count();
    $accessoriesCount = $accessoriesCount ?? $accessoriesProducts->count();
    $tiles = [
        [
            'route' => route('clothes'),
            'label' => __('site.nav.clothes'),
            'count' => $clothesCount,
            'img' => $clothesProducts->first()?->images->first(),
        ],
        [
            'route' => route('accessoris'),
            'label' => __('site.nav.accessories'),
            'count' => $accessoriesCount,
            'img' => $accessoriesProducts->first()?->images->first(),
        ],
    ];
    $sections = [
        [
            'title' => __('site.nav.clothes'),
            'route' => route('clothes'),
            'items' => $clothesProducts,
            'detail' => 'product_detail.clothes',
            'empty' => __('site.listing.empty_clothes'),
            'variant' => 'clothes',
            'extras' => ['member'],
        ],
        [
            'title' => __('site.nav.accessories'),
            'route' => route('accessoris'),
            'items' => $accessoriesProducts,
            'detail' => 'product_detail.accessories',
            'empty' => __('site.listing.empty_accessories'),
            'variant' => 'accessories',
            'extras' => ['newsletter'],
        ],
    ];
@endphp

{{-- Kategori --}}
<section class="w-full" aria-label="{{ __('site.home.shop_category') }}">
    <div class="mx-auto max-w-400 px-4 md:px-8 lg:px-12 py-8 lg:py-12 grid grid-cols-2 gap-4 md:gap-8">
        @foreach ($tiles as $n => $tile)
            <a href="{{ $tile['route'] }}"
                class="mv-tile {{ $n === 0 ? 'mv-tile--blue' : 'mv-tile--ink' }} rv-pop p-5 md:p-9 min-h-56 md:min-h-96"
                style="--i:{{ $n }}">
                @if ($tile['img'])
                    <img src="{{ Storage::url($tile['img']->image_path) }}" alt="" width="600" height="600"
                        loading="lazy" decoding="async">
                @endif
                <span class="mv-display mv-h-tile">{{ $tile['label'] }}</span>
                <span class="flex items-center justify-between mt-2 text-sm md:text-lg font-semibold">
                    <span><span data-count="{{ $tile['count'] }}">{{ $tile['count'] }}</span>
                        {{ __('site.home.designs') }}</span>
                    <i class="bi bi-arrow-up-right text-xl md:text-3xl" aria-hidden="true"></i>
                </span>
            </a>
        @endforeach
    </div>
</section>
{{-- Produk terbaru --}}
<div class="flex flex-col w-full max-w-400 gap-14 lg:gap-24 px-4 md:px-8 lg:px-12 py-10 lg:py-16">
    @foreach ($sections as $sec)
        <section class="flex flex-col gap-6 lg:gap-8"
            style="content-visibility:auto;contain-intrinsic-size:auto 600px;">
            <div class="flex items-end justify-between gap-4">
                <h2 class="mv-display mv-h-section rv-title min-w-0"><span>{{ $sec['title'] }}</span></h2>
                <a href="{{ $sec['route'] }}" class="mv-chip shrink-0 rv">{{ __('site.home.shop_all') }}<i
                        class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @if ($sec['items']->isNotEmpty())
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-7 md:gap-x-6 md:gap-y-10">
                    @foreach ($sec['items'] as $product)
                        @include('partials.shop.product-card', [
                            'product' => $product,
                            'routeName' => $sec['detail'],
                            'i' => $loop->index,
                            'eager' => false,
                        ])
                    @endforeach
                </div>
            @else
                @include('partials.shop.empty', [
                    'text' => $sec['empty'],
                    'variant' => $sec['variant'],
                    'extras' => $sec['extras'],
                ])
            @endif
        </section>
    @endforeach
</div>

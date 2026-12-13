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
        ],
        [
            'title' => __('site.nav.accessories'),
            'route' => route('accessoris'),
            'items' => $accessoriesProducts,
            'detail' => 'product_detail.accessories',
            'empty' => __('site.listing.empty_accessories'),
        ],
    ];
@endphp

{{-- Kategori --}}
<section class="w-full bg-band" aria-label="{{ __('site.home.shop_category') }}">
    <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-14 py-8 lg:py-12 grid grid-cols-2 gap-3 md:gap-5">
        @foreach ($tiles as $n => $tile)
            <a href="{{ $tile['route'] }}" class="mv-tile rv-pop p-5 md:p-8 md:min-h-80" style="--i:{{ $n }}">
                @if ($tile['img'])
                    <img src="{{ Storage::url($tile['img']->image_path) }}" alt="" width="600" height="600"
                        loading="lazy" decoding="async">
                @endif
                <span class="mv-display text-3xl md:text-6xl">{{ $tile['label'] }}</span>
                <span class="flex items-center justify-between mt-2 text-sm md:text-base text-white/85">
                    <span><span data-count="{{ $tile['count'] }}">{{ $tile['count'] }}</span>
                        {{ __('site.home.designs') }}</span>
                    <i class="bi bi-arrow-up-right text-lg md:text-2xl" aria-hidden="true"></i>
                </span>
            </a>
        @endforeach
    </div>
</section>

{{-- Produk terbaru --}}
<div class="flex flex-col w-full max-w-7xl gap-14 lg:gap-20 px-4 md:px-6 lg:px-14 py-12 lg:py-20">
    @foreach ($sections as $sec)
        <section class="flex flex-col gap-6" style="content-visibility:auto;contain-intrinsic-size:auto 600px;">
            <div class="flex items-end justify-between gap-4">
                <h2 class="mv-display text-5xl md:text-7xl rv-title"><span>{{ $sec['title'] }}</span></h2>
                <a href="{{ $sec['route'] }}" class="mv-chip shrink-0 rv">{{ __('site.home.shop_all') }}<i
                        class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            @if ($sec['items']->isNotEmpty())
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-7 md:gap-x-5">
                    @foreach ($sec['items'] as $product)
                        @include('components/product-card', [
                            'product' => $product,
                            'routeName' => $sec['detail'],
                            'i' => $loop->index,
                            'eager' => false,
                        ])
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-line bg-white/60 py-14 text-center rv">
                    <p class="mv-display text-3xl">{{ __('site.listing.empty_title') }}</p>
                    <p class="text-sm text-muted mt-2">{{ $sec['empty'] }}</p>
                </div>
            @endif
        </section>
    @endforeach
</div>

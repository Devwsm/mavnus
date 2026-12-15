{{-- Halaman kategori. Props: $title, $detailRoute, $emptyText, $emptyVariant ('clothes'|'accessories'), $products (paginator), $kicker --}}
<section class="flex flex-col w-full max-w-400 gap-6 lg:gap-8 px-4 md:px-8 lg:px-12 pb-16"
    style="padding-top: calc(var(--hh) + 1.5rem);">
    <div class="rounded-4xl {{ $tone ?? 'bg-cobalt text-white' }} px-6 py-9 md:px-12 md:py-14 relative overflow-hidden">
        <p class="text-sm font-bold opacity-80">{{ $kicker ?? '' }}</p>
        <h1 class="mv-display mv-h-page rv-title mt-1"><span>{{ $title }}</span></h1>
        <span
            class="absolute -right-6 -bottom-10 text-9xl md:scale-200 origin-bottom-right leading-none opacity-15 rotate-12 select-none"
            aria-hidden="true"><i class="bi {{ $icon ?? 'bi-bag' }}"></i></span>
    </div>
    @include('partials.shop.filters')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-7 md:gap-x-6 md:gap-y-10">
        @forelse ($products as $product)
            @include('partials.shop.product-card', [
                'product' => $product,
                'routeName' => $detailRoute,
                'i' => $loop->index,
                'eager' => $loop->index < 4,
            ])
        @empty
            @include('partials.shop.empty', [
                'text' => $emptyText,
                'variant' => $emptyVariant ?? 'clothes',
                'reset' => request()->hasAny(['price_min', 'price_max']),
            ])
        @endforelse
    </div>
    @if ($products->hasPages())
        <div class="mt-6">
            {{ $products->links('partials.shop.pagination') }}
        </div>
    @endif
</section>

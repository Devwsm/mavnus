{{-- Halaman kategori. Props: $title, $detailRoute, $emptyText, $products (paginator) --}}
<section class="flex flex-col w-full max-w-7xl gap-6 px-4 md:px-6 lg:px-14 pb-16"
    style="padding-top: calc(var(--hh) + 2rem);">
    <div class="flex flex-col gap-1">
        <h1 class="mv-display text-4xl md:text-6xl rv-title"><span>{{ $title }}</span></h1>
    </div>

    @include('components/filters')

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-6 md:gap-x-5 md:gap-y-8">
        @forelse ($products as $product)
            @include('components/product-card', [
                'product' => $product,
                'routeName' => $detailRoute,
                'i' => $loop->index,
                'eager' => $loop->index < 4,
            ])
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-line bg-white/60 py-16 text-center">
                <p class="mv-display text-xl">{{ __('site.listing.empty_title') }}</p>
                <p class="text-sm text-muted mt-2">{{ $emptyText }}</p>
                @if (request()->hasAny(['price_min', 'price_max']))
                    <a href="{{ route(request()->route()->getName()) }}"
                        class="mv-btn mv-btn--ink mt-5">{{ __('site.listing.reset') }}</a>
                @endif
            </div>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="mt-6">
            {{ $products->links('components.pagination-light') }}
        </div>
    @endif
</section>

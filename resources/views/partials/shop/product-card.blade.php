{{--
    Kartu produk (dipakai di beranda & halaman kategori).
    Props: $product, $routeName, $i (urutan), $eager (muat gambar segera)
--}}
@php
    $img = $product->images->first();
    $stock =
        $product->category === 'clothes'
            ? ($product->relationLoaded('variants')
                ? (int) $product->variants->sum('stock')
                : null)
            : (int) $product->stock;
    $isNew = $product->created_at && $product->created_at->gt(now()->subDays(14));
    $isLow = $stock !== null && $stock > 0 && $stock <= \App\Models\product::LOW_STOCK_THRESHOLD;
@endphp
<a href="{{ route($routeName, $product->slug) }}" class="mv-card rv-card" style="--i:{{ ($i ?? 0) % 4 }}">
    <div class="mv-card__media">
        @if ($img)
            <img src="{{ Storage::url($img->image_path) }}" width="600" height="600" alt="{{ $product->name }}"
                decoding="async" loading="{{ $eager ?? false ? 'eager' : 'lazy' }}">
        @else
            <div class="w-full h-full flex items-center justify-center text-white/20 text-4xl">
                <i class="bi bi-image" aria-hidden="true"></i>
            </div>
        @endif
        @if ($isLow)
            <span class="mv-card__tag mv-card__tag--low">{{ __('site.product.badge_low') }}</span>
        @elseif ($isNew)
            <span class="mv-card__tag">{{ __('site.product.badge_new') }}</span>
        @endif
    </div>
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-1 md:gap-3 pt-3 px-1">
        <h3 class="font-display font-bold text-base md:text-lg leading-snug tracking-tight">{{ $product->name }}</h3>
        <p class="text-sm font-bold text-cobalt-ink whitespace-nowrap md:pt-0.5">
            {{ $product->formatted_price }}</p>
    </div>
</a>

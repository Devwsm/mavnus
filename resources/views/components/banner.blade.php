@php
    // Banner berisi teks yang ikut di-desain ke dalam gambar, jadi tidak bisa diterjemahkan lewat file lang/.
    // Solusinya: satu gambar per bahasa. Letakkan di public/aset/banner/ dengan nama:
    //   banner-id-1600.webp, banner-id-800.webp  (atau cukup banner-id.jpg)
    //   banner-en-1600.webp, banner-en-800.webp  (atau cukup banner-en.jpg)
    // Kalau file bahasa yang dipilih belum ada, otomatis jatuh ke banner-1600.webp / banner.jpg yang lama.
    $bannerLocale = app()->getLocale();
    $bannerPick = function (int $size) use ($bannerLocale): string {
        $candidates = [
            "aset/banner/banner-{$bannerLocale}-{$size}.webp",
            "aset/banner/banner-{$bannerLocale}.jpg",
            "aset/banner/banner-{$size}.webp",
            'aset/banner/banner.jpg',
        ];
        foreach ($candidates as $path) {
            $full = public_path($path);
            if (is_file($full) && filesize($full) > 0) {
                return asset($path);
            }
        }

        return asset('aset/banner/banner.jpg');
    };
    $banner1600 = $bannerPick(1600);
    $banner800 = $bannerPick(800);
    $tickers = (array) __('site.home.ticker');
@endphp
<section class="w-full bg-black overflow-hidden" style="padding-top: var(--hh);">
    {{-- Banner promo: satu gambar, satu tautan. Banner = elemen LCP, jadi dimuat paling awal. --}}
    <a href="{{ route('clothes') }}" aria-label="{{ __('site.home.banner_cta') }}"
        class="mv-hero block w-full max-w-[100rem] mx-auto px-3 pt-3 md:px-6 md:pt-6 lg:px-10 lg:pt-8">
        <img src="{{ $banner1600 }}" srcset="{{ $banner800 }} 800w, {{ $banner1600 }} 1600w" sizes="100vw"
            alt="{{ __('site.home.banner_alt') }}" width="1600" height="400" loading="eager" fetchpriority="high"
            decoding="async" class="w-full rounded-card md:rounded-3xl object-cover">
    </a>

    {{-- Ticker (animasi CSS murni, ringan) --}}
    <div class="mv-marquee mv-hero-ticker mt-4" aria-hidden="true">
        <div class="mv-marquee__track">
            @foreach ([0, 1] as $copy)
                <div class="mv-marquee__group">
                    @foreach ($tickers as $text)
                        <span>{{ $text }}</span><span class="mv-marquee__ball"></span>
                    @endforeach
                    @foreach ($tickers as $text)
                        <span>{{ $text }}</span><span class="mv-marquee__ball"></span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

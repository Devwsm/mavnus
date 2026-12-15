{{--
    Tampilan saat belum ada produk: kumpulan kartu berwarna (bukan satu kotak putih).
    Props:
      $text      penjelasan singkat
      $reset     (opsional) true = tampilkan tombol "reset filter" di kartu utama
      $variant   (opsional) 'clothes' (default) | 'accessories' -> menentukan kombinasi warna
      $extras    (opsional) kartu pendamping yang tampil: 'member', 'category', 'newsletter'.
                 Default semuanya (halaman kategori). Di beranda cukup satu per bagian
                 supaya dua bagian kosong tidak menampilkan kartu yang sama dua kali.

    Aturan warna: kartu yang bersebelahan (kiri-kanan maupun atas-bawah, termasuk saat
    ditumpuk di mobile) tidak pernah sama. Semua kelas ditulis utuh supaya terbaca Tailwind.
--}}
@php
    $emptyVariant = ($variant ?? 'clothes') === 'accessories' ? 'accessories' : 'clothes';
    $emptyExtras = $extras ?? ['member', 'category', 'newsletter'];
    $emptyFull = count($emptyExtras) > 1;
    $emptyUser = auth()->user();

    $palettes = [
        'clothes' => [
            'icon' => 'bi-handbag',
            'main' => 'bg-cobalt text-white',
            'mainDotA' => 'bg-hot',
            'mainDotB' => 'bg-white/15',
            'member' => 'bg-ink text-white',
            'memberDotA' => 'bg-cobalt',
            'memberDotB' => 'bg-hot',
            'category' => 'bg-hot text-white',
            'categoryIcon' => 'bi-box-seam',
            'categoryLabel' => __('site.nav.accessories'),
            'categoryRoute' => route('accessoris'),
            'categoryDot' => 'bg-ink',
        ],
        'accessories' => [
            'icon' => 'bi-box-seam',
            'main' => 'bg-ink text-white',
            'mainDotA' => 'bg-cobalt',
            'mainDotB' => 'bg-hot',
            'member' => 'bg-hot text-white',
            'memberDotA' => 'bg-ink',
            'memberDotB' => 'bg-cobalt',
            'category' => 'bg-cobalt text-white',
            'categoryIcon' => 'bi-handbag',
            'categoryLabel' => __('site.nav.clothes'),
            'categoryRoute' => route('clothes'),
            'categoryDot' => 'bg-hot',
        ],
    ];
    $pal = $palettes[$emptyVariant];
@endphp
<div class="col-span-full grid gap-4 lg:gap-5 lg:grid-cols-12 rv">
    {{-- Kartu utama --}}
    <div
        class="relative overflow-hidden rounded-4xl {{ $pal['main'] }} on-dark p-6 md:p-10 flex flex-col justify-end min-h-72 md:min-h-80 lg:col-span-7 lg:-rotate-1">
        <span class="absolute -right-12 -top-16 h-64 w-64 rounded-full {{ $pal['mainDotA'] }}" aria-hidden="true"></span>
        <span class="absolute right-40 -bottom-10 h-24 w-24 rounded-full {{ $pal['mainDotB'] }}"
            aria-hidden="true"></span>
        <i class="bi {{ $pal['icon'] }} absolute right-6 bottom-2 text-9xl md:text-[10rem] leading-none opacity-20 rotate-12 select-none"
            aria-hidden="true"></i>
        <span
            class="absolute left-5 top-5 md:left-8 md:top-8 -rotate-3 inline-flex items-center gap-2 rounded-2xl bg-white px-4 py-2 text-sm font-bold text-ink shadow-sm">
            <i class="bi bi-stars text-hot"
                aria-hidden="true"></i>{{ !empty($reset) ? __('site.empty_state.no_match') : __('site.empty_state.soon') }}
        </span>
        <div class="relative max-w-md">
            <p class="mv-display text-4xl md:text-5xl">{{ __('site.listing.empty_title') }}</p>
            <p class="mt-3 text-base md:text-lg text-white/85 leading-relaxed">{{ $text }}</p>
            @if (!empty($reset))
                <a href="{{ route(request()->route()->getName()) }}"
                    class="mv-btn bg-white text-ink hover:bg-white/90 mt-6">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>{{ __('site.listing.reset') }}
                </a>
            @endif
        </div>
    </div>

    {{-- Kartu member --}}
    @if (in_array('member', $emptyExtras, true))
        <div
            class="relative overflow-hidden rounded-4xl {{ $pal['member'] }} on-dark p-6 md:p-8 flex flex-col justify-between gap-8 min-h-64 lg:col-span-5 lg:rotate-1">
            <span class="absolute -right-10 -top-12 h-44 w-44 rounded-full {{ $pal['memberDotA'] }}"
                aria-hidden="true"></span>
            <span class="absolute right-24 -bottom-8 h-20 w-20 rounded-full {{ $pal['memberDotB'] }}"
                aria-hidden="true"></span>
            <div class="relative flex items-center justify-between gap-3">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-white/80">{{ __('site.empty_state.member_kicker') }}</span>
                <i class="bi bi-person-vcard text-3xl" aria-hidden="true"></i>
            </div>
            @if ($emptyUser)
                <div class="relative flex flex-col gap-5">
                    <div class="flex items-center gap-4 min-w-0">
                        <span
                            class="w-14 h-14 shrink-0 rounded-full bg-white text-ink flex items-center justify-center mv-display text-3xl">{{ Str::upper(Str::substr($emptyUser->name, 0, 1)) }}</span>
                        <span class="min-w-0">
                            <span class="block mv-display text-2xl truncate">{{ $emptyUser->name }}</span>
                            @if ($emptyUser->created_at)
                                <span
                                    class="block text-sm text-white/80">{{ __('account.member_since', ['year' => $emptyUser->created_at->format('Y')]) }}</span>
                            @endif
                        </span>
                    </div>
                    <a href="{{ route('account') }}" class="mv-btn bg-white text-ink hover:bg-white/90 self-start">
                        {{ __('site.empty_state.member_open') }}<i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <div class="relative flex flex-col gap-5">
                    <div>
                        <p class="mv-display text-3xl">{{ __('site.empty_state.member_title') }}</p>
                        <p class="mt-2 text-white/85 leading-relaxed">{{ __('site.empty_state.member_text') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        <a href="{{ route('register') }}" class="mv-btn bg-white text-ink hover:bg-white/90">
                            {{ __('site.empty_state.member_register') }}<i class="bi bi-arrow-up-right"
                                aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('login') }}"
                            class="text-sm font-bold underline underline-offset-4 hover:no-underline">{{ __('site.empty_state.member_login') }}</a>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Kartu kategori lain (gaya "Lanjut belanja" di halaman akun) --}}
    @if (in_array('category', $emptyExtras, true))
        <a href="{{ $pal['categoryRoute'] }}"
            class="group relative overflow-hidden rounded-4xl {{ $pal['category'] }} on-dark p-6 md:p-8 min-h-56 flex flex-col justify-end transition hover:-translate-y-1 lg:col-span-5 lg:-rotate-1">
            <span class="absolute -right-8 -top-10 h-36 w-36 rounded-full {{ $pal['categoryDot'] }}"
                aria-hidden="true"></span>
            <i class="bi {{ $pal['categoryIcon'] }} absolute right-4 top-3 text-8xl opacity-25 -rotate-12 transition group-hover:rotate-0"
                aria-hidden="true"></i>
            <span class="relative text-sm font-bold text-white/85">{{ __('site.empty_state.category_kicker') }}</span>
            <span class="relative mv-display text-3xl md:text-4xl">{{ $pal['categoryLabel'] }}</span>
            <span
                class="relative mt-1 inline-flex items-center gap-1 text-sm font-semibold text-white/90">{{ __('site.home.shop_all') }}<i
                    class="bi bi-arrow-right transition group-hover:translate-x-1" aria-hidden="true"></i></span>
        </a>
    @endif

    {{-- Kartu kabar rilis: mengarah ke form email di footer --}}
    @if (in_array('newsletter', $emptyExtras, true))
        <div
            class="relative overflow-hidden rounded-4xl bg-paper text-ink border border-line p-6 md:p-8 flex flex-col justify-between gap-6 min-h-56 {{ $emptyFull ? 'lg:col-span-7' : 'lg:col-span-5' }} lg:rotate-1">
            <span class="absolute -right-10 -bottom-12 h-40 w-40 rounded-full bg-band" aria-hidden="true"></span>
            <span class="absolute right-28 -bottom-6 h-14 w-14 rounded-full bg-hot" aria-hidden="true"></span>
            <span
                class="relative w-14 h-14 rounded-full bg-ink text-white flex items-center justify-center text-2xl -rotate-6">
                <i class="bi bi-envelope-heart" aria-hidden="true"></i>
            </span>
            <div class="relative">
                <p class="mv-display text-3xl">{{ __('site.empty_state.news_title') }}</p>
                <p class="mt-2 text-muted leading-relaxed max-w-sm">{{ __('site.empty_state.news_text') }}</p>
                <a href="#newsletterForm" class="mv-btn mv-btn--ink mt-5"
                    onclick="var f=document.getElementById('newsletterEmail'); if(f){ event.preventDefault(); f.scrollIntoView({behavior:'smooth',block:'center'}); f.focus({preventScroll:true}); }">
                    {{ __('site.empty_state.news_cta') }}<i class="bi bi-arrow-down" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    @endif
</div>

@php
    $links = [
        ['href' => route('home'), 'on' => request()->routeIs('home'), 'label' => __('site.nav.home')],
        [
            'href' => route('clothes'),
            'on' => request()->routeIs('clothes', 'product_detail.clothes'),
            'label' => __('site.nav.clothes'),
        ],
        [
            'href' => route('accessoris'),
            'on' => request()->routeIs('accessoris', 'product_detail.accessories'),
            'label' => __('site.nav.accessories'),
        ],
    ];
    $accountOn = request()->routeIs('account', 'account.*');
@endphp

{{-- Header. Drawer, pencarian & keranjang sengaja di LUAR <header> (header ikut bergeser saat disembunyikan,
     elemen fixed di dalamnya akan ikut bergeser). --}}
<header id="mvHeader" class="mv-header on-dark">
    <div class="mv-header__in">
        {{-- Burger (mobile/tablet) --}}
        <div class="flex items-center lg:hidden">
            <button id="menuBtn" type="button" data-menu-open aria-label="{{ __('site.nav.open_menu') }}"
                aria-expanded="false" aria-controls="mobileMenu" class="mv-iconbtn text-3xl!">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </div>

        {{-- Logo. Selalu di atas fold, jadi tidak di-lazy-load. <picture> = hanya satu versi yang diunduh. --}}
        <a href="{{ route('home') }}"
            class="inline-flex items-center justify-self-center lg:justify-self-start min-h-11" aria-label="Mavnus">
            <picture>
                <source media="(min-width: 1024px)"
                    srcset="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-White.png') }}"
                    width="624" height="89">
                <img src="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-2-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-2-White.png') }}"
                    width="416" height="195" fetchpriority="high" alt="Whisnu Santika" class="h-10 w-auto lg:h-6">
            </picture>
        </a>

        {{-- Menu desktop --}}
        <nav class="mv-nav hidden lg:flex" aria-label="{{ __('site.footer.shop_title') }}">
            @foreach ($links as $l)
                <a href="{{ $l['href'] }}"
                    @if ($l['on']) aria-current="page" @endif>{{ $l['label'] }}</a>
            @endforeach
        </nav>

        {{-- Aksi --}}
        <div class="flex items-center justify-end gap-0.5">
            <button type="button" data-search-open aria-expanded="false" aria-controls="searchPanel"
                aria-label="{{ __('site.nav.open_search') }}" class="mv-searchpill">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>{{ __('site.nav.search') }}</span>
                <kbd aria-hidden="true">/</kbd>
            </button>
            <button type="button" data-search-open aria-expanded="false" aria-controls="searchPanel"
                aria-label="{{ __('site.nav.open_search') }}" class="mv-iconbtn mv-search-icon">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>
            <div class="hidden lg:block">
                @include('components/lang-switcher', ['variant' => 'dropdown', 'uid' => 'langDesktop'])
            </div>
            <a href="{{ route('account') }}" aria-label="{{ __('site.nav.my_account') }}"
                class="mv-iconbtn hidden lg:inline-flex {{ $accountOn ? 'text-white!' : '' }}">
                <i class="bi {{ $accountOn ? 'bi-person-fill' : 'bi-person' }}" aria-hidden="true"></i>
            </a>
            @include('components/cart', ['part' => 'button'])
        </div>
    </div>
</header>

{{-- Pencarian --}}
<div id="searchBackdrop" class="mv-backdrop z-85!" data-search-close></div>
<div id="searchPanel" class="mv-search" role="dialog" aria-modal="true"
    aria-label="{{ __('site.nav.search_label') }}">
    <div class="mv-search__bar on-dark">
        <div class="mv-search__field">
            <i class="bi bi-search text-lg text-white/60 pl-2" aria-hidden="true"></i>
            <label for="searchInput" class="sr-only">{{ __('site.nav.search_label') }}</label>
            <input id="searchInput" type="search" enterkeyhint="search" autocomplete="off" autocapitalize="off"
                spellcheck="false" placeholder="{{ __('site.nav.search_placeholder') }}" class="mv-search__input">
            <button id="searchClear" type="button" hidden aria-label="{{ __('site.nav.clear') }}"
                class="mv-iconbtn w-10! h-10!">
                <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
            </button>
            <button type="button" data-search-close
                class="px-3 min-h-11 text-sm font-semibold text-white/80 hover:text-white">
                {{ __('site.nav.search_close') }}
            </button>
        </div>
    </div>
    <div class="mv-search__body">
        <div class="mv-search__inner">
            <div id="searchIdle" class="flex flex-col gap-5">
                <div id="searchRecent" hidden>
                    <p class="text-sm font-semibold mb-2">{{ __('site.nav.recent') }}</p>
                    <div data-list class="flex flex-wrap gap-2"></div>
                </div>
                <div>
                    <p class="text-sm font-semibold mb-2">{{ __('site.nav.browse') }}</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('clothes') }}" class="mv-chip"><i class="bi bi-bag"
                                aria-hidden="true"></i>{{ __('site.nav.clothes') }}</a>
                        <a href="{{ route('accessoris') }}" class="mv-chip"><i class="bi bi-box-seam"
                                aria-hidden="true"></i>{{ __('site.nav.accessories') }}</a>
                    </div>
                </div>
            </div>
            <div id="searchResults" hidden aria-live="polite"></div>
        </div>
    </div>
</div>

{{-- Drawer menu (mobile/tablet) --}}
<div id="menuBackdrop" class="mv-backdrop" data-menu-close></div>
<div id="mobileMenu" class="mv-drawer mv-drawer--left on-dark" role="dialog" aria-modal="true"
    aria-label="{{ __('site.nav.open_menu') }}">
    <div class="flex items-center justify-between h-16 px-3">
        <span class="mv-display text-xl text-white/60 pl-2">Mavnus</span>
        <button id="menuClose" type="button" data-menu-close aria-label="{{ __('site.nav.close_menu') }}"
            class="mv-iconbtn text-3xl!">
            <i class="bi bi-x" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="flex flex-col gap-3 px-6 pt-6 flex-1 overflow-y-auto">
        @foreach ($links as $i => $l)
            <a href="{{ $l['href'] }}" class="mv-menu-link" style="--i:{{ $i }}"
                @if ($l['on']) aria-current="page" @endif>
                @if ($l['on'])
                    <span class="w-2.5 h-2.5 rounded-full bg-cobalt shrink-0"></span>
                @endif
                {{ $l['label'] }}
            </a>
        @endforeach
        <a href="{{ route('account') }}" class="mv-menu-link text-2xl! mt-4" style="--i:3"
            @if ($accountOn) aria-current="page" @endif>
            <i class="bi {{ $accountOn ? 'bi-person-fill' : 'bi-person' }}" aria-hidden="true"></i>
            {{ __('site.nav.my_account') }}
        </a>
    </nav>
    <div class="px-6 py-6 border-t border-white/10">
        <p class="text-sm text-white/60 mb-2">{{ __('site.lang.label') }}</p>
        @include('components/lang-switcher', ['variant' => 'list', 'uid' => 'langDrawer'])
    </div>
</div>

@include('components/cart', ['part' => 'drawer'])

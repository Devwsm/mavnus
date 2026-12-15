@php
    $links = [
        ['href' => route('home'), 'on' => request()->routeIs('home'), 'label' => __('site.nav.home')],
        ['href' => route('clothes'), 'on' => request()->routeIs('clothes', 'product_detail.clothes'), 'label' => __('site.nav.clothes')],
        ['href' => route('accessoris'), 'on' => request()->routeIs('accessoris', 'product_detail.accessories'), 'label' => __('site.nav.accessories')],
        ['href' => route('footer'), 'on' => request()->routeIs('footer'), 'label' => __('site.nav.help')],
    ];
    $accountOn = request()->routeIs('account', 'account.*');
@endphp

{{-- Header melayang berbentuk pil. Drawer, pencarian & keranjang sengaja di LUAR <header>
    (header ikut bergeser saat disembunyikan, elemen fixed di dalamnya akan ikut bergeser). --}}
<header id="mvHeader" class="mv-header">
    <div class="mv-header__in">
        <a href="{{ route('home') }}" class="inline-flex items-center min-h-11 shrink-0" aria-label="Mavnus">
            <img src="{{ asset('aset/logo/Whisnu-Santika_Logo-2025-Black.png') }}" width="624" height="89"
                fetchpriority="high" alt="Whisnu Santika" class="h-5 sm:h-6 w-auto">
            <span class="mv-display text-xl ml-2.5 pl-2.5 border-l border-line hidden sm:inline">Mavnus</span>
        </a>

        {{-- Menu desktop --}}
        <nav class="mv-nav hidden lg:flex" aria-label="{{ __('site.footer.shop_title') }}">
            @foreach ($links as $l)
                <a href="{{ $l['href'] }}" @if ($l['on']) aria-current="page" @endif>{{ $l['label'] }}</a>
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
                @include('partials.lang-switcher', ['variant' => 'dropdown', 'uid' => 'langDesktop'])
            </div>
            <a href="{{ route('account') }}" aria-label="{{ __('site.nav.my_account') }}"
                class="mv-iconbtn hidden lg:inline-flex">
                <i class="bi {{ $accountOn ? 'bi-person-fill' : 'bi-person' }}" aria-hidden="true"></i>
            </a>
            @include('partials.cart', ['part' => 'button'])
            <button id="menuBtn" type="button" data-menu-open aria-label="{{ __('site.nav.open_menu') }}"
                aria-expanded="false" aria-controls="mobileMenu" class="mv-iconbtn lg:hidden text-2xl!">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

{{-- Pencarian --}}
<div id="searchBackdrop" class="mv-backdrop z-85!" data-search-close></div>
<div id="searchPanel" class="mv-search" role="dialog" aria-modal="true" aria-label="{{ __('site.nav.search_label') }}">
    <div class="mv-search__bar">
        <div class="mv-search__field">
            <i class="bi bi-search text-lg text-muted pl-2" aria-hidden="true"></i>
            <label for="searchInput" class="sr-only">{{ __('site.nav.search_label') }}</label>
            <input id="searchInput" type="search" enterkeyhint="search" autocomplete="off" autocapitalize="off"
                spellcheck="false" placeholder="{{ __('site.nav.search_placeholder') }}" class="mv-search__input">
            <button id="searchClear" type="button" hidden aria-label="{{ __('site.nav.clear') }}"
                class="mv-iconbtn w-10! h-10!">
                <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
            </button>
            <button type="button" data-search-close class="mv-chip">{{ __('site.nav.search_close') }}</button>
        </div>
    </div>
    <div class="mv-search__body">
        <div class="mv-search__inner">
            <div id="searchIdle" class="flex flex-col gap-5">
                <div id="searchRecent" hidden data-remove-label="{{ __('site.nav.recent_remove') }}">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-bold">{{ __('site.nav.recent') }}</p>
                        <button type="button" data-recent-clear
                            class="text-sm font-bold text-hot hover:text-hot-deep underline underline-offset-4">{{ __('site.nav.recent_clear') }}</button>
                    </div>
                    <div data-list class="flex flex-wrap gap-2"></div>
                </div>
                <div>
                    <p class="text-sm font-bold mb-2">{{ __('site.nav.browse') }}</p>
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

{{-- Menu samping (mobile/tablet) --}}
<div id="menuBackdrop" class="mv-backdrop" data-menu-close></div>
<div id="mobileMenu" class="mv-drawer mv-drawer--left" role="dialog" aria-modal="true"
    aria-label="{{ __('site.nav.open_menu') }}">
    <div class="flex items-center justify-between h-16 px-4 shrink-0">
        <span class="mv-display text-xl">Mavnus</span>
        <button id="menuClose" type="button" data-menu-close aria-label="{{ __('site.nav.close_menu') }}"
            class="mv-iconbtn text-3xl!">
            <i class="bi bi-x" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="flex flex-col gap-1 px-6 pt-4 flex-1 overflow-y-auto" aria-label="{{ __('site.footer.shop_title') }}">
        @foreach ($links as $i => $l)
            <a href="{{ $l['href'] }}" class="mv-menu-link" style="--i:{{ $i }}"
                @if ($l['on']) aria-current="page" @endif>
                @if ($l['on'])
                    <span class="w-3 h-3 rounded-full bg-cobalt shrink-0"></span>
                @endif
                {{ $l['label'] }}
            </a>
        @endforeach
        <a href="{{ route('account') }}" class="mv-menu-link" style="--i:{{ count($links) }}"
            @if ($accountOn) aria-current="page" @endif>
            <i class="bi {{ $accountOn ? 'bi-person-fill' : 'bi-person' }} text-2xl" aria-hidden="true"></i>
            {{ __('site.nav.my_account') }}
        </a>
    </nav>
    <div class="px-6 py-5 border-t border-line shrink-0">
        <p class="text-sm text-muted mb-1">{{ __('site.lang.label') }}</p>
        @include('partials.lang-switcher', ['variant' => 'list', 'uid' => 'langDrawer'])
    </div>
</div>

@include('partials.cart', ['part' => 'drawer'])

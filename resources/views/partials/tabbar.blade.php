{{-- Tab bar mengambang di bawah layar (mobile & tablet). Di desktop menu ada di header. --}}
@php
    $tabs = [
        ['on' => request()->routeIs('home'), 'href' => route('home'), 'icon' => 'bi-house', 'on_icon' => 'bi-house-fill', 'label' => __('site.nav.home')],
        ['on' => request()->routeIs('clothes', 'product_detail.clothes'), 'href' => route('clothes'), 'icon' => 'bi-bag', 'on_icon' => 'bi-bag-fill', 'label' => __('site.nav.clothes')],
        ['on' => request()->routeIs('accessoris', 'product_detail.accessories'), 'href' => route('accessoris'), 'icon' => 'bi-box-seam', 'on_icon' => 'bi-box-seam-fill', 'label' => __('site.nav.accessories')],
        ['on' => request()->routeIs('account', 'account.*', 'login', 'register'), 'href' => route('account'), 'icon' => 'bi-person', 'on_icon' => 'bi-person-fill', 'label' => __('site.nav.my_account')],
    ];
@endphp
<nav class="mv-tabbar lg:hidden" aria-label="{{ __('site.nav.tabbar') }}">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['href'] }}" @if ($tab['on']) aria-current="page" @endif>
            <i class="bi {{ $tab['on'] ? $tab['on_icon'] : $tab['icon'] }}" aria-hidden="true"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>

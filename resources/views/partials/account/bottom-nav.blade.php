{{--
    Bottom nav mengambang khusus halaman akun (mobile/tablet saja; desktop pakai sidebar).
    Tombol "Keluar" wajib konfirmasi (SweetAlert) supaya tidak ke-tap tanpa sengaja.
    Props: $active ('home' | 'orders' | 'account')
--}}
@php
    $navItems = [
        [
            'key' => 'home',
            'label' => __('account.bottom_nav.home'),
            'icon' => 'bi-house',
            'iconActive' => 'bi-house-fill',
            'route' => route('home'),
        ],
        [
            'key' => 'orders',
            'label' => __('account.bottom_nav.orders'),
            'icon' => 'bi-bag',
            'iconActive' => 'bi-bag-fill',
            'route' => route('account.orders'),
        ],
        [
            'key' => 'account',
            'label' => __('account.bottom_nav.account'),
            'icon' => 'bi-person',
            'iconActive' => 'bi-person-fill',
            'route' => route('account'),
        ],
    ];
@endphp
<nav aria-label="{{ __('account.bottom_nav.label') }}" class="mv-bottomnav lg:hidden on-dark">
    <div class="grid grid-cols-4 gap-1">
        @foreach ($navItems as $item)
            @php $isActive = $active === $item['key']; @endphp
            <a href="{{ $item['route'] }}" @if ($isActive) aria-current="page" @endif>
                <i class="bi {{ $isActive ? $item['iconActive'] : $item['icon'] }} text-lg" aria-hidden="true"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
        <button type="button" onclick="confirmLogoutMobile()" class="text-hot-soft!">
            <i class="bi bi-box-arrow-right text-lg" aria-hidden="true"></i>
            <span>{{ __('account.menu.logout') }}</span>
        </button>
    </div>
</nav>
{{-- Logout harus POST (bukan link GET) biar gak bisa dipicu lewat <img>/link dari situs lain --}}
<form id="logoutFormMobile" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
@once
    <script>
        function confirmLogoutMobile() {
            Swal.fire({
                icon: 'question',
                title: @json(__('account.logout.title')),
                text: @json(__('account.logout.text')),
                showCancelButton: true,
                confirmButtonText: @json(__('account.logout.confirm')),
                cancelButtonText: @json(__('account.logout.cancel')),
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logoutFormMobile').submit();
                }
            });
        }
    </script>
@endonce

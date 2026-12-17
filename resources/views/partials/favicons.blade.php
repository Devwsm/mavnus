{{-- Ikon tab browser. Toko pakai ikon biru, area staf (dashboard + login crew) pakai ikon hitam
    supaya staf tidak salah tab. Ganti angka ?v= kalau ikonnya diubah (browser menyimpan favicon lama). --}}
@php
    $isStaffArea = request()->routeIs('crew.*') || request()->is('dashboard', 'dashboard/*');
    $iconSuffix = $isStaffArea ? '-dashboard' : '';
@endphp
<link rel="icon" href="{{ asset('favicon' . $iconSuffix . '.ico') }}?v=2" sizes="48x48">
<link rel="icon" href="{{ asset('favicon' . $iconSuffix . '.svg') }}?v=2" type="image/svg+xml" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon' . $iconSuffix . '.png') }}?v=2">

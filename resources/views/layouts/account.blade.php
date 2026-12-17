{{--
    Layout khusus halaman akun ("Akun Saya", "Riwayat Pesanan", "Edit Profil").
    Beda dari template.layout: TANPA footer besar, diganti bottom nav fixed
    gaya app biar user gampang pindah antar halaman akun (mirip Shopee/Tokopedia).

    Section yang bisa diisi halaman turunan:
    - $active (variabel Blade, wajib) → 'home' | 'orders' | 'account' untuk highlight tab bottom nav
    - @section('hideBottomNav') isi apa aja (mis. 'yes') → bottom nav disembunyikan
        (dipakai account-edit.blade.php karena udah ada sticky "Simpan Perubahan" sendiri)
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-ground">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('site.meta.default_title'))</title>
    <meta name="description" content="@yield('meta_description', __('site.meta.default_description'))">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Social share --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Mavnus">
    <meta property="og:title" content="@yield('title', __('site.meta.default_title'))">
    <meta property="og:description" content="@yield('meta_description', __('site.meta.default_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('aset/og/og-mavnus.jpg') . '?v=2')">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Mavnus - toko merchandise resmi Whisnu Santika">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="@yield('og_image', asset('aset/og/og-mavnus.jpg') . '?v=2')">

    <meta name="theme-color" content="#f4f4f5">
    @include('partials.js-config')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.favicons')
</head>

<body class="bg-ground flex flex-col w-full min-h-dvh">
    @include('partials.navbar')
    <div class="flex flex-col justify-center items-center w-full">
        @yield('content')
    </div>
    @hasSection('hideBottomNav')
    @else
        @include('partials.account.bottom-nav', ['active' => $active ?? 'account'])
    @endif
</body>

</html>

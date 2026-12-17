<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-ground">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f4f5">

    <title>@yield('title', __('site.meta.default_title'))</title>
    <meta name="description" content="@yield('meta_description', __('site.meta.default_description'))">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Social share --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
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

    {{-- Dipasang di <head> supaya SUDAH ada sebelum script inline di halaman jalan.
        Semua teks dari server/API yang disisipkan lewat innerHTML WAJIB lewat fungsi ini,
        kalau tidak, nama produk berisi <script> / <img onerror> akan dieksekusi di browser pembeli. --}}
    <script>
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            })[ch]);
        }
    </script>
    @include('partials.js-config')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.favicons')
    @stack('head')
</head>

<body class="bg-ground flex flex-col w-full min-h-dvh">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-100 focus:bg-white focus:text-black focus:px-4 focus:py-2 focus:rounded-full">{{ __('site.nav.skip') }}</a>
    @include('partials.navbar')
    <div class="flex flex-col justify-center items-center flex-1">
        @yield('content')
    </div>
    @include('partials.footer')
    @include('partials.tabbar')
</body>

</html>

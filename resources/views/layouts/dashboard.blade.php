<!DOCTYPE html>
<html lang="id" class="bg-zinc-950" style="color-scheme: dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Mavnus</title>
    <meta name="theme-color" content="#0a0a0a">
    @include('partials.favicons')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    // Badge di menu: pesanan yang menunggu diproses & produk yang stoknya perlu dicek.
    $navPending = \App\Models\Order::where('status', 'pending')->count();
    $navLow = \App\Support\Stock::lowCount();
    $staffName = session('name', 'Staf');
    $quickQ = request()->routeIs('dashboard.search') && is_string(request()->query('q')) ? request()->query('q') : '';

    // [rute, label, ikon, pola rute aktif, badge, warna badge]
    $menu = [
        ['dashboard', 'Beranda', 'bi-house-door', ['dashboard'], 0, ''],
        ['dashboard.orders', 'Pesanan', 'bi-bag-check', ['dashboard.orders*'], $navPending, 'bg-hot text-white'],
        [
            'dashboard.produk',
            'Produk',
            'bi-box-seam',
            ['dashboard.produk*', 'produk.*'],
            $navLow,
            'bg-amber-400 text-zinc-950',
        ],
        ['dashboard.members', 'Anggota', 'bi-people', ['dashboard.members*'], 0, ''],
        ['dashboard.visitors', 'Pengunjung', 'bi-bar-chart-line', ['dashboard.visitors*'], 0, ''],
        [
            'dashboard.import-export',
            'Laporan & backup',
            'bi-file-earmark-arrow-down',
            ['dashboard.import-export*'],
            0,
            '',
        ],
    ];
    // 4 menu utama di bar bawah (HP); sisanya ada di lembar "Lainnya"
    $mobileMain = array_slice($menu, 0, 4);
    $mobileMore = array_slice($menu, 4);
@endphp

<body class="mv-dash bg-zinc-950 text-zinc-100 antialiased min-h-screen font-sans">

    {{-- ===== Sidebar (layar lebar) ===== --}}
    <aside
        class="hidden lg:flex fixed inset-y-0 left-0 w-64 flex-col gap-6 border-r border-white/8 bg-zinc-950 p-5 z-30">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 pt-1">
            <span
                class="w-10 h-10 rounded-2xl bg-hot text-white flex items-center justify-center font-extrabold text-lg">M</span>
            <span class="leading-tight">
                <span class="block font-bold text-white text-lg">Mavnus</span>
                <span class="block text-xs text-zinc-500">Ruang kerja staf</span>
            </span>
        </a>

        <a href="{{ route('dashboard.produk.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white text-zinc-950 font-semibold py-3 hover:bg-zinc-200 transition">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Produk baru
        </a>

        <nav class="flex flex-col gap-1" aria-label="Menu dashboard">
            @foreach ($menu as [$routeName, $label, $icon, $patterns, $badge, $badgeClass])
                @php $active = request()->routeIs(...$patterns); @endphp
                <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif
                    class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-[15px] font-medium transition
                        {{ $active ? 'bg-white/10 text-white' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="bi {{ $icon }} text-lg {{ $active ? 'text-hot' : '' }}" aria-hidden="true"></i>
                    <span class="flex-1">{{ $label }}</span>
                    @if ($badge > 0)
                        <span
                            class="min-w-6 h-6 px-1.5 rounded-full text-xs font-bold flex items-center justify-center {{ $badgeClass }}">{{ $badge }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="mt-auto flex flex-col gap-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
                class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-sm text-zinc-400 hover:bg-white/5 hover:text-white transition">
                <i class="bi bi-shop text-lg" aria-hidden="true"></i> Lihat toko
            </a>
            <div class="flex items-center gap-3 rounded-2xl border border-white/8 bg-white/3 p-3">
                <x-dash.avatar :name="$staffName" />
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="truncate text-sm font-semibold text-white">{{ $staffName }}</p>
                    <p class="text-xs text-zinc-500">Staf Mavnus</p>
                </div>
                <button type="button" onclick="confirmCrewLogout()" title="Keluar" aria-label="Keluar"
                    class="w-9 h-9 rounded-xl text-zinc-400 hover:text-white hover:bg-white/10 transition">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        {{-- ===== Bar atas: pencarian pesanan, produk, dan anggota (selalu ada, tekan "/" untuk langsung mengetik) ===== --}}
        <div class="sticky top-0 z-20 border-b border-white/8 bg-zinc-950/85 backdrop-blur">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 h-16 flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="lg:hidden w-9 h-9 rounded-xl bg-hot text-white font-extrabold flex items-center justify-center shrink-0">M</a>
                <form action="{{ route('dashboard.search') }}" method="GET" role="search" class="flex-1 relative">
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500"
                        aria-hidden="true"></i>
                    <label for="quick-search" class="sr-only">Cari pesanan, produk, atau anggota</label>
                    <input id="quick-search" type="search" name="q" value="{{ $quickQ }}" maxlength="100"
                        autocomplete="off" placeholder="Cari pesanan, produk, atau anggota"
                        class="w-full truncate rounded-full bg-white/5 border border-white/8 pl-11 pr-4 sm:pr-14 py-2.5 text-sm text-white placeholder:text-zinc-500 focus:outline-none focus:border-white/25 focus:bg-white/8">
                    <kbd
                        class="hidden sm:block absolute right-4 top-1/2 -translate-y-1/2 rounded-md border border-white/10 px-1.5 text-xs text-zinc-500">/</kbd>
                </form>
                <a href="{{ route('dashboard.produk.create') }}"
                    class="lg:hidden w-10 h-10 rounded-full bg-white text-zinc-950 flex items-center justify-center shrink-0"
                    aria-label="Produk baru">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <main id="main-content" class="mx-auto max-w-6xl px-4 sm:px-6 py-6 pb-32 lg:pb-14">
            @yield('content')
        </main>
    </div>

    {{-- ===== Bar bawah (HP) ===== --}}
    <nav class="lg:hidden fixed inset-x-0 bottom-0 z-30 border-t border-white/10 bg-zinc-950/95 backdrop-blur pb-[env(safe-area-inset-bottom)]"
        aria-label="Menu dashboard">
        <div class="grid grid-cols-5">
            @foreach ($mobileMain as [$routeName, $label, $icon, $patterns, $badge, $badgeClass])
                @php $active = request()->routeIs(...$patterns); @endphp
                <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif
                    class="relative flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium {{ $active ? 'text-white' : 'text-zinc-500' }}">
                    <i class="bi {{ $icon }} text-xl {{ $active ? 'text-hot' : '' }}" aria-hidden="true"></i>
                    {{ $label }}
                    @if ($badge > 0)
                        <span
                            class="absolute top-1.5 left-1/2 ml-2 min-w-4.5 h-4.5 px-1 rounded-full text-[10px] font-bold flex items-center justify-center {{ $badgeClass }}">{{ $badge }}</span>
                    @endif
                </a>
            @endforeach
            <button type="button" onclick="document.getElementById('more-sheet').classList.toggle('hidden')"
                class="flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium text-zinc-500">
                <i class="bi bi-three-dots text-xl" aria-hidden="true"></i> Lainnya
            </button>
        </div>
    </nav>

    <div id="more-sheet" class="hidden lg:hidden fixed inset-0 z-40" role="dialog" aria-label="Menu lainnya">
        <div class="absolute inset-0 bg-black/60"
            onclick="document.getElementById('more-sheet').classList.add('hidden')"></div>
        <div
            class="absolute inset-x-0 bottom-0 rounded-t-3xl border-t border-white/10 bg-zinc-900 p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] flex flex-col gap-1">
            <div class="mx-auto mb-3 h-1.5 w-10 rounded-full bg-white/15"></div>
            @foreach ($mobileMore as [$routeName, $label, $icon])
                <a href="{{ route($routeName) }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-zinc-200 hover:bg-white/5">
                    <i class="bi {{ $icon }} text-xl text-zinc-400" aria-hidden="true"></i>
                    {{ $label }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-zinc-200 hover:bg-white/5">
                <i class="bi bi-shop text-xl text-zinc-400" aria-hidden="true"></i> Lihat toko
            </a>
            <button type="button" onclick="confirmCrewLogout()"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-left text-red-400 hover:bg-red-500/10">
                <i class="bi bi-box-arrow-right text-xl" aria-hidden="true"></i> Keluar ({{ $staffName }})
            </button>
        </div>
    </div>

    <form id="crewLogoutForm" method="POST" action="{{ route('crew.logout') }}" class="hidden">@csrf</form>

    @include('partials.alerts')

    <script>
        // Tombol "/" langsung ke kolom cari (kecuali sedang mengetik di kolom lain)
        document.addEventListener('keydown', (e) => {
            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
            const t = e.target;
            if (t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT' || t
                    .isContentEditable)) return;
            e.preventDefault();
            document.getElementById('quick-search')?.focus();
        });

        // Tanya dulu sebelum keluar, biar tidak ketap tidak sengaja
        function confirmCrewLogout() {
            Swal.fire({
                title: 'Keluar dari dashboard?',
                text: 'Kamu perlu masuk lagi nanti untuk mengelola toko.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'mv-btn mv-btn--hot',
                    cancelButton: 'mv-btn mv-btn--ghost'
                },
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('crewLogoutForm').submit();
            });
        }
    </script>
</body>

</html>

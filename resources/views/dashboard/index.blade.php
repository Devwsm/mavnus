@extends('layouts.dashboard')
@section('title', 'Beranda')
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $hour = (int) now()->format('G');
        $greeting =
            $hour < 11
                ? 'Selamat pagi'
                : ($hour < 15
                    ? 'Selamat siang'
                    : ($hour < 19
                        ? 'Selamat sore'
                        : 'Selamat malam'));

        // Hal yang perlu ditindak staf. Kosong = semuanya beres.
        $attention = collect([
            [
                'show' => $pendingOrders > 0,
                'text' => $pendingOrders . ' pesanan menunggu diproses',
                'href' => route('dashboard.orders', ['status' => 'pending']),
                'tone' => 'bg-amber-400/12 text-amber-200 hover:bg-amber-400/20',
                'icon' => 'bi-bag-check',
            ],
            [
                'show' => $outOfStockCount > 0,
                'text' => $outOfStockCount . ' stok habis',
                'href' => route('dashboard.produk', ['filter' => 'nonaktif']),
                'tone' => 'bg-red-500/12 text-red-200 hover:bg-red-500/20',
                'icon' => 'bi-box-seam',
            ],
            [
                'show' => $lowStockCount > 0,
                'text' => $lowStockCount . ' stok menipis',
                'href' => route('dashboard.produk', ['filter' => 'stok']),
                'tone' => 'bg-amber-400/12 text-amber-200 hover:bg-amber-400/20',
                'icon' => 'bi-exclamation-triangle',
            ],
        ])->where('show');
    @endphp

    <x-dash.page :title="'Halo, ' . (session('name') ?: session('user'))" :subtitle="$greeting . '. ' . now()->translatedFormat('l, d F Y') . '. Ini ringkasan toko hari ini.'" />

    <div class="flex flex-col gap-6">
        {{-- 1. Yang perlu dikerjakan sekarang --}}
        @if ($attention->isNotEmpty())
            <section class="rounded-3xl border border-amber-400/20 bg-amber-400/5 p-5 sm:p-6">
                <h2 class="text-base font-semibold text-white">Perlu ditindak</h2>
                <p class="mt-1 text-sm text-zinc-400">Klik salah satu untuk langsung ke bagian yang dimaksud.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($attention as $item)
                        <a href="{{ $item['href'] }}"
                            class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold transition {{ $item['tone'] }}">
                            <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>{{ $item['text'] }}
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        @else
            <section class="flex items-center gap-3 rounded-3xl border border-emerald-400/20 bg-emerald-400/5 p-5">
                <span class="w-10 h-10 rounded-full bg-emerald-400/15 text-emerald-300 flex items-center justify-center"><i
                        class="bi bi-check-lg text-xl" aria-hidden="true"></i></span>
                <p class="text-emerald-100">Semua beres. Tidak ada pesanan menunggu atau stok yang perlu dicek.</p>
            </section>
        @endif

        {{-- 2. Angka utama --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <x-dash.stat label="Omzet bulan ini" :value="$rupiah($omzetBulanIni)" icon="bi-cash-coin" tone="good"
                note="Dari pesanan yang sudah selesai" />
            <x-dash.stat label="Pesanan" :value="$totalOrders" icon="bi-bag-check" tone="brand" :href="route('dashboard.orders')"
                :note="$pendingOrders > 0 ? $pendingOrders . ' menunggu diproses' : 'Tidak ada yang menunggu'" />
            <x-dash.stat label="Produk aktif" :value="$totalProdukAktif" icon="bi-box-seam" :href="route('dashboard.produk')" :note="$scheduledCount > 0 ? $scheduledCount . ' rilis terjadwal' : 'Tampil di toko'" />
            <x-dash.stat label="Anggota" :value="$totalMembers" icon="bi-people" :href="route('dashboard.members')" :note="$newMembersThisMonth > 0
                ? '+' . $newMembersThisMonth . ' bulan ini'
                : 'Belum ada yang baru bulan ini'" />
        </div>

        {{-- 3. Pesanan terbaru + stok yang perlu dicek --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-dash.card title="Pesanan terbaru" :href="route('dashboard.orders')" link="Lihat semua">
                <div class="flex flex-col -mx-2">
                    @forelse ($recentOrders as $order)
                        <a href="{{ route('dashboard.orders.show', $order) }}"
                            class="flex items-center justify-between gap-3 rounded-2xl px-3 py-3 hover:bg-white/5 transition">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-white">{{ $order->customer_name }}</p>
                                <p class="text-xs text-zinc-500">{{ $order->order_number }} ·
                                    {{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                <span class="text-sm font-semibold text-white">{{ $rupiah($order->total) }}</span>
                                <x-dash.status :order="$order" :icon="false" />
                            </div>
                        </a>
                    @empty
                        <x-dash.empty icon="bi-receipt" title="Belum ada pesanan"
                            text="Pesanan dari toko akan muncul di sini begitu pembeli checkout." />
                    @endforelse
                </div>
            </x-dash.card>

            <x-dash.card title="Stok perlu dicek" :href="route('dashboard.produk', ['filter' => 'stok'])" link="Kelola produk">
                <div class="flex flex-col -mx-2">
                    @forelse ($criticalItems as $item)
                        @php $productId = $item['product']?->id_product; @endphp
                        <a href="{{ $productId ? route('dashboard.produk', ['q' => $item['product']->name]) : route('dashboard.produk') }}"
                            class="flex items-center gap-3 rounded-2xl px-3 py-3 hover:bg-white/5 transition">
                            <x-dash.thumb :path="$item['product']?->images->first()?->image_path" :alt="$item['product']?->name" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium text-white">
                                    {{ $item['product']?->name ?? 'Produk tidak ditemukan' }}</p>
                                <p class="text-xs text-zinc-500">{{ $item['label'] }}</p>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $item['stock'] === 0 ? 'bg-red-500/15 text-red-300' : 'bg-amber-400/15 text-amber-300' }}">
                                {{ $item['stock'] === 0 ? 'Habis' : 'Sisa ' . $item['stock'] }}
                            </span>
                        </a>
                    @empty
                        <x-dash.empty icon="bi-box-seam" title="Stok aman"
                            text="Produk yang stoknya habis atau tinggal sedikit akan muncul di sini." />
                    @endforelse
                </div>
            </x-dash.card>
        </div>

        {{-- 4. Penjualan: baru tampil kalau sudah ada pesanan selesai, supaya tidak ada grafik kosong --}}
        @if ($hasSales)
            <div class="grid gap-4 lg:grid-cols-5">
                <x-dash.card title="Omzet 6 bulan terakhir" class="lg:col-span-3">
                    <div class="flex items-end gap-2 sm:gap-3 h-52">
                        @foreach ($omzetPerBulan as $bulan)
                            @php $height = $bulan['total'] > 0 ? max(6, round(($bulan['total'] / $omzetPerBulanMax) * 100)) : 3; @endphp
                            <div class="flex-1 flex flex-col items-center justify-end gap-2 h-full min-w-0">
                                <span
                                    class="text-[11px] text-zinc-400 whitespace-nowrap">{{ $bulan['total'] > 0 ? 'Rp' . number_format($bulan['total'] / 1000, 0, ',', '.') . 'rb' : '-' }}</span>
                                <div class="w-full rounded-t-xl {{ $bulan['total'] > 0 ? 'bg-emerald-500/70' : 'bg-white/8' }}"
                                    style="height: {{ $height }}%"></div>
                                <span class="text-[11px] text-zinc-500 whitespace-nowrap">{{ $bulan['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-dash.card>
                <x-dash.card title="Produk terlaris" class="lg:col-span-2">
                    <div class="flex flex-col gap-3">
                        @foreach ($topProduk as $index => $item)
                            <div class="flex items-center gap-3">
                                <span class="w-5 text-center text-sm font-bold text-zinc-600">{{ $index + 1 }}</span>
                                <x-dash.thumb :path="$item->product_image" :alt="$item->product_name" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-white">{{ $item->product_name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $item->total_qty }} terjual</p>
                                </div>
                                <span
                                    class="text-sm font-semibold text-emerald-300">{{ $rupiah($item->total_omzet) }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-dash.card>
            </div>
        @else
            <x-dash.card title="Penjualan">
                <x-dash.empty icon="bi-graph-up" title="Belum ada penjualan selesai"
                    text="Grafik omzet dan produk terlaris muncul di sini setelah ada pesanan yang berstatus selesai." />
            </x-dash.card>
        @endif

        {{-- 5. Satu baris tenang untuk pengunjung (detailnya di halaman Pengunjung) --}}
        <p class="text-center text-sm text-zinc-500">
            {{ $visitsToday }} pengunjung hari ini ·
            <a href="{{ route('dashboard.visitors') }}" class="underline underline-offset-4 hover:text-white">Lihat
                statistik pengunjung</a>
        </p>
    </div>
@endsection

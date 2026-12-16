@extends('layouts.dashboard')
@section('title', 'Hasil pencarian')
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $total = array_sum($counts);
    @endphp

    <x-dash.page title="Hasil pencarian" :subtitle="$q !== '' ? 'Kata kunci: ' . $q . '. Dicari di pesanan, produk, dan anggota.' : 'Ketik kata kunci di kolom cari atas untuk mencari pesanan, produk, dan anggota sekaligus.'" />

    @if ($q === '')
        <x-dash.card>
            <x-dash.empty icon="bi-search" title="Mau cari apa?"
                text="Bisa nomor pesanan, nama atau no. HP pembeli, nama produk, atau nama dan email anggota." />
        </x-dash.card>
    @elseif ($total === 0)
        <x-dash.card>
            <x-dash.empty icon="bi-search" title="Tidak ada yang cocok"
                text="Coba kata kunci lain, misalnya sebagian nama atau 4 angka terakhir nomor HP." />
        </x-dash.card>
    @else
        <div class="flex flex-col gap-4">

            {{-- Pesanan --}}
            @if ($counts['orders'] > 0)
                <x-dash.card flush :title="'Pesanan (' . $counts['orders'] . ')'" :href="route('dashboard.orders', ['q' => $q])" link="Lihat semua">
                    <div class="flex flex-col px-2 pb-2 sm:px-3 sm:pb-3">
                        @foreach ($orders as $order)
                            <a href="{{ route('dashboard.orders.show', $order) }}"
                                class="flex items-center gap-4 rounded-2xl px-3 py-3 transition hover:bg-white/5">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-white">{{ $order->order_number }}</p>
                                    <p class="truncate text-sm text-zinc-400">{{ $order->customer_name }} <span
                                            class="text-zinc-500">· {{ $order->customer_phone }}</span></p>
                                </div>
                                <div class="hidden text-sm text-zinc-500 sm:block">
                                    {{ $order->created_at->translatedFormat('d M Y') }}</div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <span class="text-sm font-semibold text-white">{{ $rupiah($order->total) }}</span>
                                    <x-dash.status :order="$order" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                </x-dash.card>
            @endif

            {{-- Produk --}}
            @if ($counts['products'] > 0)
                <x-dash.card flush :title="'Produk (' . $counts['products'] . ')'" :href="route('dashboard.produk', ['q' => $q])" link="Lihat semua">
                    <div class="flex flex-col px-2 pb-2 sm:px-3 sm:pb-3">
                        @foreach ($products as $item)
                            @php $stock = $item->category === 'clothes' ? (int) $item->variants->sum('stock') : (int) $item->stock; @endphp
                            <a href="{{ route('dashboard.produk.edit', $item) }}"
                                class="flex items-center gap-4 rounded-2xl px-3 py-3 transition hover:bg-white/5">
                                <x-dash.thumb :path="$item->images->first()?->image_path" :alt="$item->name" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-white">{{ $item->name }}</p>
                                    <p class="truncate text-sm text-zinc-500">
                                        {{ $item->category === 'clothes' ? 'Pakaian' : 'Aksesoris' }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-semibold text-white">{{ $rupiah($item->price) }}</p>
                                    <p class="text-xs {{ $stock > 0 ? 'text-zinc-500' : 'text-red-300' }}">
                                        {{ $stock > 0 ? 'Stok ' . $stock : 'Habis' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </x-dash.card>
            @endif

            {{-- Anggota --}}
            @if ($counts['members'] > 0)
                <x-dash.card flush :title="'Anggota (' . $counts['members'] . ')'" :href="route('dashboard.members', ['q' => $q])" link="Lihat semua">
                    <div class="flex flex-col px-2 pb-2 sm:px-3 sm:pb-3">
                        @foreach ($members as $member)
                            <a href="{{ route('dashboard.members.show', $member) }}"
                                class="flex items-center gap-4 rounded-2xl px-3 py-3 transition hover:bg-white/5">
                                <x-dash.avatar :name="$member->name" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-white">{{ $member->name }}</p>
                                    <p class="truncate text-sm text-zinc-500">{{ $member->email }}</p>
                                </div>
                                <p class="shrink-0 text-sm text-zinc-400">{{ $member->orders_count }} pesanan</p>
                            </a>
                        @endforeach
                    </div>
                </x-dash.card>
            @endif
        </div>
    @endif
@endsection

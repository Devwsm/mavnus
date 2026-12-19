@extends('layouts.dashboard')
@section('title', $member->name)
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $profile = [
            ['Email', $member->email],
            ['Nomor HP', $member->phone ?: '-'],
            ['Alamat', $member->address ?: '-'],
            ['Bergabung', $member->created_at->translatedFormat('d M Y, H:i') . ' WIB'],
        ];
    @endphp

    <div class="pb-6">
        <a href="{{ route('dashboard.members') }}" class="inline-flex items-center gap-1.5 text-sm text-zinc-400 hover:text-white mb-4 transition">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Semua anggota
        </a>
        <div class="flex items-center gap-4">
            <x-dash.avatar :name="$member->name" size="w-16 h-16 text-2xl" />
            <div class="min-w-0">
                <h1 class="truncate text-2xl sm:text-3xl font-bold tracking-tight text-white">{{ $member->name }}</h1>
                <p class="text-zinc-400">Anggota sejak {{ $member->created_at->translatedFormat('d M Y') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4">
        <x-dash.stat label="Total Pesanan" :value="$orderCount" icon="bi-bag-check" />
        <x-dash.stat label="Total Belanja" :value="$rupiah($totalSpent)" icon="bi-cash-coin" tone="good" note="Dari pesanan yang sudah selesai" />
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-5">
        <div class="flex flex-col gap-4 lg:col-span-2">
            <x-dash.card title="Data anggota">
                <dl class="flex flex-col gap-4 text-sm">
                    @foreach ($profile as [$label, $value])
                        <div>
                            <dt class="text-zinc-500">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-white wrap-break-word">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-dash.card>
            <x-dash.card title="Status pesanan">
                <div class="grid grid-cols-2 gap-2">
                    @foreach (\App\Models\Order::STATUS_META as $status => $meta)
                        <div class="flex items-center justify-between rounded-2xl bg-white/5 px-4 py-3">
                            <span class="text-sm text-zinc-300">{{ $meta['label'] }}</span>
                            <span class="font-bold text-white">{{ $statusCounts[$status] }}</span>
                        </div>
                    @endforeach
                </div>
            </x-dash.card>
        </div>

        <x-dash.card title="Pesanan terbaru" class="lg:col-span-3">
            <div class="flex flex-col -mx-2">
                @forelse ($orders as $order)
                    <a href="{{ route('dashboard.orders.show', $order) }}"
                        class="flex items-center justify-between gap-3 rounded-2xl px-3 py-3 transition hover:bg-white/5">
                        <div class="min-w-0">
                            <p class="font-medium text-white">{{ $order->order_number }}</p>
                            <p class="text-xs text-zinc-500">
                                {{ $order->created_at->translatedFormat('d M Y') }} · {{ $order->items->sum('quantity') }} barang
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                            <span class="text-sm font-semibold text-white">{{ $rupiah($order->total) }}</span>
                            <x-dash.status :order="$order" :icon="false" />
                        </div>
                    </a>
                @empty
                    <x-dash.empty icon="bi-bag" title="Anggota ini belum pernah memesan" text="Pesanannya akan tampil di sini begitu ia checkout." />
                @endforelse
            </div>
            @if ($orderCount > $orders->count())
                <p class="mt-3 text-center text-xs text-zinc-500">Menampilkan {{ $orders->count() }} pesanan terbaru dari {{ $orderCount }}.</p>
            @endif
        </x-dash.card>
    </div>
@endsection

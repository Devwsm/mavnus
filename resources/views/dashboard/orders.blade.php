@extends('layouts.dashboard')
@section('title', 'Pesanan')
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $hasFilter = collect($filters)->filter(fn($v) => $v !== '' && $v !== null)->isNotEmpty();
        $totalAll = array_sum($statusCounts);
        $tabs = array_merge(['' => ['label' => 'Semua', 'count' => $totalAll]],
            collect(\App\Models\Order::STATUS_META)->map(fn($meta, $key) => ['label' => $meta['label'], 'count' => $statusCounts[$key] ?? 0])->all());
        $payLabels = ['paid' => 'Lunas', 'pending' => 'Menunggu bayar', 'unpaid' => 'Belum dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'];
    @endphp

    <x-dash.page title="Pesanan" subtitle="Pantau pesanan yang masuk, lalu proses satu per satu. Klik pesanan untuk melihat detail dan langkah berikutnya." />

    {{-- Tab status: satu klik, lengkap dengan jumlahnya --}}
    <div class="-mx-4 sm:mx-0 px-4 sm:px-0 overflow-x-auto pb-1">
        <div class="flex gap-2 w-max">
            @foreach ($tabs as $key => $tab)
                @php $active = ($status ?? '') === (string) $key; @endphp
                <a href="{{ route('dashboard.orders', array_filter(array_merge($filters, ['status' => $key]))) }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition whitespace-nowrap
                        {{ $active ? 'bg-white text-zinc-950' : 'bg-white/6 text-zinc-300 hover:bg-white/12' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $active ? 'bg-zinc-950/10' : 'bg-white/10 text-zinc-400' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Pencarian & rentang tanggal --}}
    <form method="GET" action="{{ route('dashboard.orders') }}" class="mt-4 grid gap-3 rounded-3xl border border-white/8 bg-zinc-900/50 p-4 sm:grid-cols-[1fr_auto_auto_auto] sm:items-end">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="flex flex-col gap-1.5">
            <label for="order-q" class="text-xs text-zinc-500">Cari</label>
            <input id="order-q" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Nomor pesanan, nama, HP, atau email"
                class="w-full rounded-2xl border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder:text-zinc-600 focus:border-hot focus:outline-none">
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="order-from" class="text-xs text-zinc-500">Dari tanggal</label>
            <input id="order-from" type="date" name="from" value="{{ $filters['from'] }}"
                class="rounded-2xl border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white focus:border-hot focus:outline-none">
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="order-to" class="text-xs text-zinc-500">Sampai tanggal</label>
            <input id="order-to" type="date" name="to" value="{{ $filters['to'] }}"
                class="rounded-2xl border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white focus:border-hot focus:outline-none">
        </div>
        <div class="flex items-center gap-3">
            <x-dash.btn type="submit" variant="primary" icon="bi-search">Cari</x-dash.btn>
            @if ($hasFilter)
                <a href="{{ route('dashboard.orders') }}" class="text-sm text-zinc-400 underline underline-offset-4 hover:text-white">Reset</a>
            @endif
        </div>
    </form>

    {{-- Daftar pesanan --}}
    <div class="mt-4 flex flex-col gap-3">
        @forelse ($orders as $order)
            @php
                $itemCount = $order->items->sum('quantity');
                $pay = $payLabels[$order->payment_status] ?? ucfirst($order->payment_status);
            @endphp
            <a href="{{ route('dashboard.orders.show', $order) }}"
                class="group flex flex-col gap-4 rounded-3xl border border-white/8 bg-zinc-900/50 p-4 sm:p-5 transition hover:border-white/20 hover:bg-zinc-900 sm:flex-row sm:items-center">
                <div class="flex items-center -space-x-3 shrink-0">
                    @foreach ($order->items->take(3) as $item)
                        <x-dash.thumb :path="$item->product_image ?: $item->product?->images->first()?->image_path" :alt="$item->product_name"
                            size="w-12 h-12" class="ring-2 ring-zinc-900" />
                    @endforeach
                    @if ($order->items->count() > 3)
                        <span class="w-12 h-12 rounded-xl bg-zinc-800 ring-2 ring-zinc-900 text-xs font-semibold text-zinc-300 flex items-center justify-center">+{{ $order->items->count() - 3 }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="font-semibold text-white">{{ $order->order_number }}</span>
                        <span class="text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }} · {{ $order->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-0.5 truncate text-sm text-zinc-300">{{ $order->customer_name }} <span class="text-zinc-500">· {{ $order->customer_phone }}</span></p>
                    <p class="text-xs text-zinc-500">{{ $itemCount }} barang · {{ $order->shipping_courier }} {{ $order->shipping_service }}</p>
                </div>
                <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-2 shrink-0">
                    <span class="text-lg font-bold text-white">{{ $rupiah($order->total) }}</span>
                    <div class="flex items-center gap-2">
                        <span class="hidden sm:inline text-xs text-zinc-500">{{ $pay }}</span>
                        <x-dash.status :order="$order" />
                    </div>
                </div>
            </a>
        @empty
            <x-dash.card>
                <x-dash.empty icon="bi-receipt"
                    :title="$hasFilter ? 'Tidak ada pesanan yang cocok dengan filter.' : 'Belum ada pesanan masuk.'"
                    :text="$hasFilter ? 'Coba kata kunci atau tanggal lain.' : 'Pesanan dari toko akan muncul di sini begitu pembeli checkout.'">
                    @if ($hasFilter)
                        <x-dash.btn :href="route('dashboard.orders')" variant="ghost" icon="bi-arrow-counterclockwise">Reset filter</x-dash.btn>
                    @endif
                </x-dash.empty>
            </x-dash.card>
        @endforelse
    </div>

    @if ($orders->hasPages())
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection

{{--
    Halaman "Detail Pesanan" - dipisah dari order-success (yang khusus buat
    layar konfirmasi abis checkout). Ini yang dibuka kalau user klik salah
    satu pesanan di Riwayat Pesanan, gaya "app shell" sama kayak halaman
    akun lainnya, dengan status badge dinamis (bukan cuma amber statis).
--}}
@php
    $active = 'orders';
@endphp
@extends('layouts.account')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full bg-ground gap-4 px-3 sm:px-6 lg:px-12 pt-(--hh) pb-28 lg:pb-14 min-h-screen max-w-400 mx-auto w-full">
        @include('partials.alerts')

        {{-- Top bar: back + judul --}}
        <div class="flex items-center gap-3 mv-panel px-4 py-3.5 lg:bg-transparent lg:shadow-none lg:px-0 lg:py-0">
            <a href="{{ route('account.orders') }}" aria-label="{{ __('account.back_orders') }}"
                class="w-11 h-11 rounded-full bg-ground lg:bg-white lg:border lg:border-line flex items-center justify-center shrink-0 hover:bg-black hover:text-white active:scale-90 transition">
                <i class="bi bi-arrow-left text-lg"></i>
            </a>
            <div class="min-w-0 flex-1">
                <h1 class="mv-display text-xl lg:text-4xl truncate">
                    {{ $order->order_number }}
                </h1>
                <p class="hidden lg:block text-muted mt-1">
                    {{ $order->created_at->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">
            {{-- Konten detail pesanan --}}
            <div class="lg:col-span-8 flex flex-col gap-4">
                {{-- Status --}}
                @php
                    $statusStyle = match ($order->status) {
                        'completed' => ['bg-band', 'text-cobalt-ink', 'bg-cobalt'],
                        'cancelled' => ['bg-hot/10', 'text-hot-deep', 'bg-hot'],
                        'shipped', 'processing' => ['bg-band', 'text-cobalt-ink', 'bg-blue-500'],
                        default => ['bg-ground', 'text-ink', 'bg-ink'],
                    };
                @endphp
                <div class="mv-panel p-4 sm:p-5 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-muted">{{ __('order.status_title') }}</p>
                        <p class="text-sm font-semibold lg:hidden mt-1">
                            {{ $order->created_at->translatedFormat('d F Y, H:i') }}
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 {{ $statusStyle[0] }} {{ $statusStyle[1] }} text-sm font-bold px-3 py-1.5 rounded-full shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full {{ $statusStyle[2] }}"></span>
                        {{ $order->localizedStatus() }}
                    </span>
                </div>

                {{-- Data penerima --}}
                <div class="mv-panel p-4 sm:p-5 flex flex-col gap-2.5">
                    <h2 class="text-sm font-bold mb-1">{{ __('order.recipient') }}</h2>
                    <p class="text-sm"><span class="text-muted">{{ __('order.name') }}:</span>
                        {{ $order->customer_name }}</p>
                    <p class="text-sm"><span class="text-muted">{{ __('order.phone') }}:</span>
                        {{ $order->customer_phone }}</p>
                    <p class="text-sm"><span class="text-muted">{{ __('order.address') }}:</span>
                        {{ $order->customer_address }}</p>
                </div>

                {{-- Rincian barang --}}
                <div class="mv-panel p-4 sm:p-5 flex flex-col gap-1">
                    <h2 class="text-sm font-bold mb-2">{{ __('order.details') }}</h2>
                    <div class="flex flex-col divide-y divide-line">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-3 py-3 first:pt-0">
                                <div class="w-12 h-12 rounded-lg bg-ground overflow-hidden shrink-0">
                                    @if ($item->product_image)
                                        <img src="{{ Storage::url($item->product_image) }}"
                                            alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex flex-col min-w-0 flex-1">
                                    <span class="text-sm font-semibold truncate">{{ $item->product_name }}</span>
                                    @if ($item->variant_label)
                                        <span class="text-xs text-muted">{{ __('order.size') }}:
                                            {{ $item->variant_label }}</span>
                                    @endif
                                    <span class="text-xs text-muted">{{ $item->quantity }}x
                                        Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                                <span class="text-sm font-semibold shrink-0">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ringkasan biaya --}}
                <div class="mv-panel p-4 sm:p-5 flex flex-col gap-2">
                    <h2 class="text-sm font-bold mb-1">{{ __('order.cost_summary') }}</h2>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted">{{ __('order.total_weight') }}</span>
                        <span class="text-muted">{{ __('order.grams', ['count' => $order->total_weight]) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted">{{ __('order.subtotal') }}</span>
                        <span class="font-semibold">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted">{{ __('order.courier') }}</span>
                        <span class="text-muted">{{ $order->shipping_courier }} - {{ $order->shipping_service }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted">{{ __('order.shipping') }}</span>
                        <span class="font-semibold">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-lg font-bold pt-3 mt-1 border-t border-line">
                        <span>{{ __('order.total') }}</span>
                        <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-4 hidden lg:block">
                @include('partials.account.aside', ['withInfo' => false])
            </div>
        </div>
    </section>
@endsection

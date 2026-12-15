{{--
    Halaman "Riwayat Pesanan". Chip filter status nyambung ke query ?status=
    di accountController::orders().
--}}
@php
    $active = 'orders';
    $activeFilter = $statusFilter ?? 'all';
@endphp
@extends('layouts.account')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full bg-ground gap-4 lg:gap-6 px-3 sm:px-6 lg:px-12 pt-(--hh) pb-28 lg:pb-14 min-h-screen max-w-400 mx-auto">
        @include('partials.alerts')

        @include('partials.account.header', ['active' => 'orders'])

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">
            <div class="lg:col-span-8 flex flex-col gap-4">
                <h1 class="mv-display text-3xl lg:text-4xl hidden lg:block">{{ __('account.orders_title') }}</h1>
                <div class="flex gap-2 overflow-x-auto pb-1 -mx-3 px-3 sm:mx-0 sm:px-0 no-scrollbar" role="navigation">
                    @foreach ($filters as $value => $label)
                        <a href="{{ route('account.orders', $value === 'all' ? [] : ['status' => $value]) }}"
                            @if ($activeFilter === $value) aria-current="true" @endif
                            class="mv-chip shrink-0 whitespace-nowrap {{ $activeFilter === $value ? 'is-on' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>

                @forelse ($orders as $order)
                    @php
                        $tone = match ($order->status) {
                            'completed' => 'bg-band text-cobalt-ink',
                            'cancelled' => 'bg-hot/10 text-hot-deep',
                            'shipped', 'processing' => 'bg-band text-cobalt-ink',
                            default => 'bg-ground text-ink',
                        };
                    @endphp
                    <a href="{{ route('account.orders.show', $order) }}"
                        class="mv-panel flex flex-col gap-4 p-4 sm:p-6 transition hover:border-ink active:scale-[0.99]">
                        <div class="flex items-center justify-between gap-2 flex-wrap pb-4 border-b border-line">
                            <div>
                                <p class="font-bold">{{ $order->order_number }}</p>
                                <p class="text-xs text-muted mt-0.5">
                                    {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                            <span class="mv-status {{ $tone }}">{{ $order->localizedStatus() }}</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            @foreach ($order->items->take(2) as $item)
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <span class="text-muted truncate">{{ $item->quantity }}x
                                        {{ $item->product_name }}</span>
                                    <span
                                        class="font-semibold shrink-0">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            @if ($order->items->count() > 2)
                                <p class="text-xs text-muted">
                                    {{ __('account.more_products', ['count' => $order->items->count() - 2]) }}</p>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-line">
                            <span class="text-sm text-muted">{{ __('account.order_total') }}</span>
                            <span class="mv-display text-2xl">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </a>
                @empty
                    <div class="mv-panel flex flex-col items-center text-center gap-3 p-10">
                        <span class="w-16 h-16 rounded-full bg-ground flex items-center justify-center text-2xl text-muted">
                            <i class="bi bi-bag" aria-hidden="true"></i>
                        </span>
                        <p class="text-muted">
                            @if ($statusFilter)
                                {{ __('account.empty_filter', ['status' => $filters[$statusFilter] ?? ucfirst($statusFilter)]) }}
                            @else
                                {{ __('account.empty') }}
                            @endif
                        </p>
                        <a href="{{ route('home') }}" class="mv-btn mv-btn--ink">{{ __('account.start_shopping') }}</a>
                    </div>
                @endforelse

                @if ($orders->hasPages())
                    <div class="mt-2">{{ $orders->links('partials.shop.pagination') }}</div>
                @endif
            </div>
            <div class="lg:col-span-4 hidden lg:block">
                @include('partials.account.aside', ['withInfo' => false])
            </div>
        </div>
    </section>
@endsection

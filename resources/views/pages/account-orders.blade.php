{{--
    Halaman "Riwayat Pesanan". Chip filter status nyambung ke query ?status=
    di accountController::orders().
--}}
@php
    $active = 'orders';
    $activeFilter = $statusFilter ?? 'all';
@endphp
@extends('template.account-layout')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full bg-ground gap-4 lg:gap-10 px-3 sm:px-6 lg:px-14 pt-24 md:pt-22 lg:pt-32 pb-28 lg:pb-14 min-h-screen">
        @include('components/errors/alerts')

        <div class="hidden lg:block">
            <h1 class="mv-display text-7xl">{{ __('account.orders_title') }}</h1>
            <p class="text-muted mt-2">{{ __('account.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-8">
            <div class="lg:col-span-1">
                <div class="lg:sticky lg:top-28">
                    @include('components.account.menu', ['active' => 'orders'])
                </div>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-4">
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
                            'completed' => 'bg-green-50 text-green-700',
                            'cancelled' => 'bg-red-50 text-red-700',
                            'shipped', 'processing' => 'bg-blue-50 text-blue-700',
                            default => 'bg-amber-50 text-amber-700',
                        };
                    @endphp
                    <a href="{{ route('account.orders.show', $order) }}"
                        class="mv-panel flex flex-col gap-4 p-4 sm:p-6 transition hover:border-black active:scale-[0.99]">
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
                            <span
                                class="mv-display normal-case text-3xl">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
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
                    <div class="mt-2">{{ $orders->links('components.pagination-light') }}</div>
                @endif
            </div>
        </div>
    </section>
@endsection

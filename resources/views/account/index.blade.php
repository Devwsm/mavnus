{{--
    Halaman "Akun Saya" (overview, read-only). Edit data dipisah ke pages.account-edit,
    diakses lewat pensil di avatar atau tombol "Ubah Data".
--}}
@php
    $active = 'account';
    $totalOrders = array_sum($orderCounts);
    $statusTiles = [
        ['key' => 'pending', 'icon' => 'bi-hourglass-split', 'tone' => 'bg-ground text-ink'],
        ['key' => 'processing', 'icon' => 'bi-box-seam', 'tone' => 'bg-band text-cobalt-ink'],
        ['key' => 'shipped', 'icon' => 'bi-truck', 'tone' => 'bg-cobalt text-white'],
        ['key' => 'completed', 'icon' => 'bi-check-circle', 'tone' => 'bg-ink text-white'],
    ];
@endphp
@extends('layouts.account')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full gap-4 lg:gap-6 px-3 sm:px-6 lg:px-12 pt-(--hh) pb-28 lg:pb-14 min-h-screen max-w-400 mx-auto">
        @include('partials.alerts')
        <h1 class="sr-only">{{ __('account.title') }}</h1>

        @include('partials.account.header', ['active' => 'account', 'orderCounts' => $orderCounts])

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">
            <div class="lg:col-span-8 flex flex-col gap-4 lg:gap-6">
                {{-- Status pesanan: angka naik saat terlihat --}}
                <div class="mv-panel p-4 sm:p-6 lg:p-8">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <div class="min-w-0">
                            <h2 class="mv-display text-2xl lg:text-3xl">{{ __('account.my_orders') }}</h2>
                            <p class="text-sm text-muted"><span data-count="{{ $totalOrders }}">{{ $totalOrders }}</span>
                                {{ __('account.orders_total_label') }}</p>
                        </div>
                        <a href="{{ route('account.orders') }}" class="mv-chip shrink-0">{{ __('account.view_all') }}<i
                                class="bi bi-chevron-right text-xs" aria-hidden="true"></i></a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                        @foreach ($statusTiles as $n => $tile)
                            <a href="{{ route('account.orders', ['status' => $tile['key']]) }}"
                                class="flex flex-col items-start gap-3 rounded-3xl border border-line p-4 transition hover:border-ink hover:-translate-y-0.5 active:scale-95">
                                <span class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center {{ $tile['tone'] }}">
                                    <i class="bi {{ $tile['icon'] }}" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0 w-full">
                                    <span class="mv-display block text-3xl leading-none"
                                        data-count="{{ $orderCounts[$tile['key']] ?? 0 }}">{{ $orderCounts[$tile['key']] ?? 0 }}</span>
                                    <span class="block text-xs text-muted mt-1">{{ __('order.status.' . $tile['key']) }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Ajak lanjut belanja --}}
                <div>
                    <h2 class="mv-display text-2xl lg:text-3xl mb-3">{{ __('account.shop_more') }}</h2>
                    <div class="grid grid-cols-2 gap-3 lg:gap-4">
                        <a href="{{ route('clothes') }}"
                            class="group relative overflow-hidden rounded-4xl bg-cobalt text-white p-5 lg:p-7 min-h-36 lg:min-h-44 flex flex-col justify-end transition hover:-translate-y-0.5">
                            <i class="bi bi-handbag absolute right-3 top-2 text-7xl lg:text-8xl opacity-20 -rotate-12 transition group-hover:rotate-0" aria-hidden="true"></i>
                            <span class="mv-display text-xl lg:text-3xl">{{ __('site.nav.clothes') }}</span>
                            <span class="text-sm text-white/80 inline-flex items-center gap-1">{{ __('site.home.shop_all') }}<i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                        </a>
                        <a href="{{ route('accessoris') }}"
                            class="group relative overflow-hidden rounded-4xl bg-hot text-white p-5 lg:p-7 min-h-36 lg:min-h-44 flex flex-col justify-end transition hover:-translate-y-0.5">
                            <i class="bi bi-box-seam absolute right-3 top-2 text-7xl lg:text-8xl opacity-20 rotate-12 transition group-hover:rotate-0" aria-hidden="true"></i>
                            <span class="mv-display text-xl lg:text-3xl">{{ __('site.nav.accessories') }}</span>
                            <span class="text-sm text-white/85 inline-flex items-center gap-1">{{ __('site.home.shop_all') }}<i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                @include('partials.account.aside', ['withInfo' => true])
            </div>
        </div>
    </section>
@endsection

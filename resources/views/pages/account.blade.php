{{--
    Halaman "Akun Saya" (overview, read-only). Edit data dipisah ke pages.account-edit,
    diakses lewat pensil di avatar atau tombol "Ubah Data".
--}}
@php
    $active = 'account';
    $totalOrders = array_sum($orderCounts);
    $statusTiles = [
        ['key' => 'pending', 'icon' => 'bi-hourglass-split', 'tone' => 'bg-amber-50 text-amber-600'],
        ['key' => 'processing', 'icon' => 'bi-box-seam', 'tone' => 'bg-blue-50 text-blue-600'],
        ['key' => 'shipped', 'icon' => 'bi-truck', 'tone' => 'bg-indigo-50 text-indigo-600'],
        ['key' => 'completed', 'icon' => 'bi-check-circle', 'tone' => 'bg-green-50 text-green-600'],
    ];
    $infoRows = [
        ['icon' => 'bi-person', 'label' => __('account.name'), 'value' => $user->name],
        ['icon' => 'bi-envelope', 'label' => __('account.email'), 'value' => $user->email],
        ['icon' => 'bi-telephone', 'label' => __('account.phone'), 'value' => $user->phone ?: '—'],
        ['icon' => 'bi-geo-alt', 'label' => __('account.address'), 'value' => $user->address ?: '—'],
    ];
@endphp
@extends('template.account-layout')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full bg-ground gap-4 lg:gap-10 px-3 sm:px-6 lg:px-14 pt-24 md:pt-22 lg:pt-32 pb-28 lg:pb-14 min-h-screen">
        @include('components/errors/alerts')

        <div class="hidden lg:block">
            <h1 class="mv-display text-7xl">{{ __('account.title') }}</h1>
            <p class="text-muted mt-2">{{ __('account.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-8">
            <div class="lg:col-span-1">
                <div class="lg:sticky lg:top-28">
                    @include('components.account.menu', ['active' => 'account'])
                </div>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-4">
                {{-- Status pesanan: angka naik saat terlihat --}}
                <div class="mv-panel p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-bold">{{ __('account.my_orders') }}</h2>
                            <p class="text-sm text-muted"><span data-count="{{ $totalOrders }}">{{ $totalOrders }}</span>
                                {{ __('account.orders_total_label') }}</p>
                        </div>
                        <a href="{{ route('account.orders') }}" class="mv-chip">{{ __('account.view_all') }}<i
                                class="bi bi-chevron-right text-xs" aria-hidden="true"></i></a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
                        @foreach ($statusTiles as $n => $tile)
                            <a href="{{ route('account.orders', ['status' => $tile['key']]) }}"
                                class="flex items-center gap-3 rounded-2xl border border-line p-3 transition hover:border-black active:scale-95">
                                <span
                                    class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center {{ $tile['tone'] }}">
                                    <i class="bi {{ $tile['icon'] }}" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="mv-display block text-3xl leading-none"
                                        data-count="{{ $orderCounts[$tile['key']] ?? 0 }}">{{ $orderCounts[$tile['key']] ?? 0 }}</span>
                                    <span
                                        class="block text-xs text-muted truncate">{{ __('order.status.' . $tile['key']) }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Informasi akun --}}
                <div class="mv-panel p-4 sm:p-6">
                    <h2 class="font-bold mb-1">{{ __('account.info') }}</h2>
                    <div class="flex flex-col divide-y divide-line">
                        @foreach ($infoRows as $row)
                            <div class="flex items-start gap-4 py-3.5">
                                <span
                                    class="w-10 h-10 rounded-full bg-ground flex items-center justify-center text-muted shrink-0">
                                    <i class="bi {{ $row['icon'] }}" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-muted">{{ $row['label'] }}</p>
                                    <p class="font-semibold wrap-break-word">{{ $row['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('account.edit') }}" class="mv-btn mv-btn--ink w-full mt-3">
                        <i class="bi bi-pencil" aria-hidden="true"></i> {{ __('account.edit_data') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

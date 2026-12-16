@extends('layouts.dashboard')
@section('title', 'Laporan & backup')
@section('content')
    @php
        $dateInput = 'w-full rounded-2xl border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white focus:border-hot focus:outline-none';
        $label = 'text-xs text-zinc-500';
    @endphp

    <x-dash.page title="Laporan & backup" subtitle="Unduh laporan pesanan untuk tim, atau simpan cadangan data sebelum ada perubahan besar." />

    <div class="flex flex-col gap-4">
        <x-dash.card title="Invoice & laporan pesanan">
            <p class="-mt-2 mb-5 max-w-2xl text-sm text-zinc-400">
                Pilih rentang tanggal dan status (boleh dikosongkan untuk semua pesanan), lalu lihat dulu atau langsung unduh.
                Invoice satu pesanan ada di halaman detail pesanan.
            </p>
            <form method="GET" class="flex flex-col gap-4">
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <label class="{{ $label }}" for="export-from">Dari tanggal</label>
                        <input type="date" id="export-from" name="from" class="{{ $dateInput }}">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="{{ $label }}" for="export-to">Sampai tanggal</label>
                        <input type="date" id="export-to" name="to" class="{{ $dateInput }}">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="{{ $label }}" for="export-status">Status</label>
                        <select id="export-status" name="status" class="{{ $dateInput }}">
                            <option value="">Semua status</option>
                            @foreach (\App\Models\Order::STATUSES as $statusOption)
                                <option value="{{ $statusOption }}">{{ \App\Models\Order::STATUS_META[$statusOption]['label'] ?? ucfirst($statusOption) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" formaction="{{ route('export.orders.preview') }}" formtarget="_blank"
                        class="inline-flex items-center gap-2 rounded-full bg-white/8 px-5 py-2.5 text-sm font-semibold text-zinc-100 transition hover:bg-white/14">
                        <i class="bi bi-eye" aria-hidden="true"></i> Lihat invoice
                    </button>
                    <button type="submit" formaction="{{ route('export.orders.pdf') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-hot px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-hot/85">
                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Unduh PDF
                    </button>
                    <button type="submit" formaction="{{ route('export.orders') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white/8 px-5 py-2.5 text-sm font-semibold text-zinc-100 transition hover:bg-white/14">
                        <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Unduh Excel
                    </button>
                </div>
            </form>
        </x-dash.card>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-dash.card title="Data produk & pesanan (.sql)">
                <p class="-mt-2 mb-5 text-sm text-zinc-400">Dipakai setelah <code class="rounded bg-white/8 px-1.5 py-0.5 text-zinc-200">migrate:fresh --seed</code> di komputer lokal.</p>
                <div class="flex flex-wrap gap-2">
                    <x-dash.btn :href="route('export.products.sql')" variant="soft" icon="bi-box-seam">Data produk</x-dash.btn>
                    <x-dash.btn :href="route('export.orders.sql')" variant="soft" icon="bi-receipt">Data pesanan</x-dash.btn>
                </div>
            </x-dash.card>

            <x-dash.card title="Backup database & foto" class="border-amber-400/20">
                <p class="-mt-2 mb-5 text-sm text-zinc-400">Unduh sebelum update besar atau pindah server. Simpan kedua file ini bersamaan.</p>
                <div class="flex flex-wrap gap-2">
                    <x-dash.btn :href="route('export.database')" variant="primary" icon="bi-database">Database lengkap</x-dash.btn>
                    <x-dash.btn :href="route('export.storage')" variant="soft" icon="bi-images">Foto (.zip)</x-dash.btn>
                </div>
            </x-dash.card>
        </div>
    </div>
@endsection

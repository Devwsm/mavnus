@extends('layouts.dashboard')
@section('title', $order->order_number)
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $payLabels = [
            'paid' => 'Lunas',
            'pending' => 'Menunggu pembayaran',
            'unpaid' => 'Belum dibayar',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
            'refunded' => 'Dikembalikan',
        ];

        // Nomor WhatsApp pembeli: 08xx -> 628xx, supaya link wa.me langsung jalan
        $digits = preg_replace('/\D+/', '', (string) $order->customer_phone);
        $waNumber = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
        $waText = 'Halo ' . $order->customer_name . ', ini dari Mavnus. Soal pesananmu ' . $order->order_number . ': ';

        // Langkah berikutnya yang paling sering dipakai staf (satu klik)
        $allowed = \App\Models\Order::nextStatuses($order->status);
        $steps = [
            'pending' => [
                'title' => 'Pesanan baru, belum diproses',
                'text' => 'Cek dulu ketersediaan barangnya, lalu mulai proses pesanan ini.',
                'next' => 'processing',
                'button' => 'Proses pesanan',
                'icon' => 'bi-gear',
            ],
            'processing' => [
                'title' => 'Sedang diproses',
                'text' => 'Kalau barang sudah dikemas dan diserahkan ke kurir, tandai sebagai dikirim.',
                'next' => 'shipped',
                'button' => 'Tandai sudah dikirim',
                'icon' => 'bi-truck',
            ],
            'shipped' => [
                'title' => 'Dalam pengiriman',
                'text' => 'Kalau pembeli sudah menerima barangnya, tandai pesanan selesai.',
                'next' => 'completed',
                'button' => 'Tandai selesai',
                'icon' => 'bi-check2-circle',
            ],
        ];
        $step = $steps[$order->status] ?? null;
        $manual = array_values(array_diff($allowed, [$order->status, $step['next'] ?? null, 'cancelled']));
        $canCancel = in_array('cancelled', $allowed, true) && $order->status !== 'cancelled';
    @endphp

    <x-dash.page :title="$order->order_number" :subtitle="$order->created_at->format('d M Y, H:i') . ' WIB'" :back="route('dashboard.orders')" backLabel="Semua pesanan">
        <x-slot:actions>
            <x-dash.status :order="$order" class="text-sm! px-4! py-1.5!" />
            <x-dash.btn :href="route('dashboard.orders.invoice', $order)" target="_blank" variant="ghost" icon="bi-eye" size="sm">Invoice</x-dash.btn>
            <x-dash.btn :href="route('dashboard.orders.invoice.pdf', $order)" variant="ghost" icon="bi-file-earmark-pdf" size="sm">PDF</x-dash.btn>
        </x-slot:actions>
    </x-dash.page>

    {{-- Langkah berikutnya --}}
    <section
        class="mb-6 rounded-3xl border p-5 sm:p-6
        {{ $order->status === 'completed' ? 'border-emerald-400/20 bg-emerald-400/5' : ($order->status === 'cancelled' ? 'border-white/8 bg-zinc-900/50' : 'border-hot/30 bg-hot/8') }}">
        @if ($step)
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-hot">Langkah berikutnya</p>
                    <h2 class="mt-1 text-lg font-semibold text-white">{{ $step['title'] }}</h2>
                    <p class="mt-1 text-sm text-zinc-400 max-w-xl">{{ $step['text'] }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if (in_array($step['next'], $allowed, true))
                        <form action="{{ route('dashboard.orders.updateStatus', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $step['next'] }}">
                            <x-dash.btn type="submit" variant="primary" size="lg"
                                :icon="$step['icon']">{{ $step['button'] }}</x-dash.btn>
                        </form>
                    @endif
                    @if ($canCancel)
                        <form action="{{ route('dashboard.orders.updateStatus', $order) }}" method="POST"
                            data-confirm="Batalkan pesanan ini? Stok barang akan dikembalikan dan pesanan tidak bisa dibuka lagi.">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <x-dash.btn type="submit" variant="danger" size="lg"
                                icon="bi-x-circle">Batalkan</x-dash.btn>
                        </form>
                    @endif
                </div>
            </div>
        @elseif ($order->status === 'completed')
            <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-emerald-400/15 text-emerald-300 flex items-center justify-center"><i
                        class="bi bi-check-lg text-xl" aria-hidden="true"></i></span>
                <div>
                    <h2 class="font-semibold text-white">Pesanan selesai</h2>
                    <p class="text-sm text-zinc-400">Tidak ada yang perlu dilakukan lagi. Kalau ada yang keliru, status bisa
                        dikembalikan lewat opsi di bawah.</p>
                </div>
            </div>
        @else
            <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-white/8 text-zinc-300 flex items-center justify-center"><i
                        class="bi bi-x-lg text-lg" aria-hidden="true"></i></span>
                <div>
                    <h2 class="font-semibold text-white">
                        {{ $order->isExpired() ? 'Pesanan kedaluwarsa' : 'Pesanan dibatalkan' }}</h2>
                    <p class="text-sm text-zinc-400">
                        {{ $order->isExpired() ? 'Tidak dibayar tepat waktu, jadi dibatalkan otomatis.' : 'Pesanan ini sudah dibatalkan.' }}
                        Stok barang sudah dikembalikan dan statusnya tidak bisa dibuka lagi.
                    </p>
                </div>
            </div>
        @endif

        @if (count($manual) > 0)
            <details class="mt-4 border-t border-white/8 pt-4">
                <summary class="cursor-pointer text-sm text-zinc-400 hover:text-white">Ubah status secara manual</summary>
                <form action="{{ route('dashboard.orders.updateStatus', $order) }}" method="POST"
                    class="mt-3 flex flex-wrap items-center gap-2">
                    @csrf @method('PATCH')
                    <select name="status"
                        class="rounded-2xl border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white focus:border-hot focus:outline-none">
                        @foreach ($manual as $statusOption)
                            <option value="{{ $statusOption }}">
                                {{ \App\Models\Order::STATUS_META[$statusOption]['label'] ?? ucfirst($statusOption) }}
                            </option>
                        @endforeach
                    </select>
                    <x-dash.btn type="submit" variant="soft" size="sm">Simpan status</x-dash.btn>
                </form>
            </details>
        @endif
    </section>

    <div class="grid gap-4 lg:grid-cols-5">
        <div class="flex flex-col gap-4 lg:col-span-3">
            <x-dash.card title="Rincian pesanan">
                <div class="flex flex-col divide-y divide-white/6 -my-3">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-3 py-3 sm:gap-4">
                            <x-dash.thumb :path="$item->product_image ?: $item->product?->images->first()?->image_path" :alt="$item->product_name" size="w-12 h-12 sm:w-16 sm:h-16" />
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-white">{{ $item->product_name }}</p>
                                @if ($item->variant_label)
                                    <p class="text-sm text-zinc-400">Ukuran {{ $item->variant_label }}</p>
                                @endif
                                <p class="text-sm text-zinc-500">{{ $item->quantity }}x @
                                    Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <span
                                class="shrink-0 whitespace-nowrap text-sm font-semibold text-white sm:text-base">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </x-dash.card>

            <x-dash.card title="Data penerima">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-zinc-500">Nama</dt>
                        <dd class="mt-0.5 font-medium text-white">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">No. HP</dt>
                        <dd class="mt-0.5 font-medium text-white">{{ $order->customer_phone }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-zinc-500">Email</dt>
                        <dd class="mt-0.5 font-medium text-white break-all">{{ $order->customer_email ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-zinc-500">Alamat</dt>
                        <dd id="order-address" class="mt-0.5 font-medium text-white leading-relaxed">
                            {{ $order->customer_address }}</dd>
                    </div>
                </dl>
                <div class="mt-5 flex flex-wrap gap-2">
                    @if ($waNumber !== '')
                        <x-dash.btn :href="'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText)" target="_blank" rel="noopener" variant="success" size="sm"
                            icon="bi-whatsapp">Chat pembeli di WhatsApp</x-dash.btn>
                    @endif
                    <x-dash.btn variant="ghost" size="sm" icon="bi-clipboard" onclick="copyAddress(this)">Salin nama,
                        HP &amp; alamat</x-dash.btn>
                </div>
            </x-dash.card>
        </div>

        <div class="lg:col-span-2">
            <x-dash.card title="Ringkasan">
                <dl class="flex flex-col gap-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-400">Total berat</dt>
                        <dd class="text-white">{{ $order->total_weight }} gram</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-400">Subtotal</dt>
                        <dd class="text-white">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-400">Kurir</dt>
                        <dd class="text-right text-white">{{ $order->shipping_courier }} - {{ $order->shipping_service }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-400">Ongkir</dt>
                        <dd class="text-white">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-white/8 pt-4 text-base">
                        <dt class="font-semibold text-white">Total</dt>
                        <dd class="font-bold text-white">Rp{{ number_format($order->total, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-400">Pembayaran</dt>
                        <dd class="text-white">{{ $payLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                        </dd>
                    </div>
                </dl>
            </x-dash.card>
        </div>
    </div>

    <script>
        // Salin data penerima, siap ditempel ke aplikasi kurir
        function copyAddress(btn) {
            const text = @json($order->customer_name . "\n" . $order->customer_phone . "\n" . $order->customer_address);
            navigator.clipboard.writeText(text).then(() => {
                const old = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Tersalin';
                setTimeout(() => (btn.innerHTML = old), 1800);
            });
        }

        // Konfirmasi sebelum tindakan yang tidak bisa dibatalkan (mis. batalkan pesanan)
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmed) return;
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin?',
                    text: form.dataset.confirm,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, lanjutkan',
                    cancelButtonText: 'Kembali',
                    customClass: {
                        confirmButton: 'mv-btn mv-btn--hot',
                        cancelButton: 'mv-btn mv-btn--ghost'
                    },
                }).then((r) => {
                    if (r.isConfirmed) {
                        form.dataset.confirmed = '1';
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection

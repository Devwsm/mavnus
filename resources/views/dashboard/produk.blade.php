@extends('layouts.dashboard')
@section('title', 'Produk')
@section('content')
    @php
        $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.');
        $tabs = [
            'semua' => 'Semua',
            'aktif' => 'Tersedia',
            'stok' => 'Perlu stok',
            'terjadwal' => 'Terjadwal',
            'nonaktif' => 'Habis',
        ];
        $hasFilter = $q !== '' || $filter !== 'semua' || $category !== '';
        $low = \App\Models\product::LOW_STOCK_THRESHOLD;
        $stockTone = fn($n) => $n <= 0
            ? 'border-red-500/50 text-red-300'
            : ($n <= $low
                ? 'border-amber-400/50 text-amber-200'
                : 'border-white/10 text-white');
    @endphp

    <x-dash.page title="Produk"
        subtitle="Cek stok sekilas, ubah angkanya langsung di kartu, atau buka produk untuk mengubah detailnya.">
        <x-slot:actions>
            <x-dash.btn :href="route('dashboard.produk.create')" variant="primary" icon="bi-plus-lg">Produk baru</x-dash.btn>
        </x-slot:actions>
    </x-dash.page>

    {{-- Tab saringan --}}
    <div class="-mx-4 sm:mx-0 px-4 sm:px-0 overflow-x-auto pb-1">
        <div class="flex gap-2 w-max">
            @foreach ($tabs as $key => $label)
                @php $active = $filter === $key; @endphp
                <a href="{{ route('dashboard.produk', array_filter(['filter' => $key === 'semua' ? null : $key, 'q' => $q, 'kategori' => $category])) }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium whitespace-nowrap transition {{ $active ? 'bg-white text-zinc-950' : 'bg-white/6 text-zinc-300 hover:bg-white/12' }}">
                    {{ $label }}
                    <span
                        class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $active ? 'bg-zinc-950/10' : 'bg-white/10 text-zinc-400' }}">{{ $counts[$key] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard.produk') }}" class="mt-4 flex flex-wrap items-center gap-3">
        @if ($filter !== 'semua')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
        <div class="relative flex-1 min-w-56">
            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500" aria-hidden="true"></i>
            <label for="product-q" class="sr-only">Cari produk</label>
            <input id="product-q" type="search" name="q" value="{{ $q }}" maxlength="100"
                placeholder="Cari nama produk"
                class="w-full rounded-full border border-white/10 bg-zinc-900/60 py-3 pl-11 pr-4 text-sm text-white placeholder:text-zinc-500 focus:border-hot focus:outline-none">
        </div>
        <label for="product-cat" class="sr-only">Kategori</label>
        <select id="product-cat" name="kategori" onchange="this.form.submit()"
            class="rounded-full border border-white/10 bg-zinc-900/60 px-4 py-3 text-sm text-white focus:border-hot focus:outline-none">
            <option value="">Semua kategori</option>
            <option value="clothes" @selected($category === 'clothes')>Pakaian</option>
            <option value="accessories" @selected($category === 'accessories')>Aksesoris</option>
        </select>
        <x-dash.btn type="submit" variant="soft" icon="bi-search">Cari</x-dash.btn>
        @if ($hasFilter)
            <a href="{{ route('dashboard.produk') }}"
                class="text-sm text-zinc-400 underline underline-offset-4 hover:text-white">Reset</a>
        @endif
    </form>

    @if ($products->isEmpty())
        <x-dash.card class="mt-4">
            @if ($hasFilter)
                <x-dash.empty icon="bi-search" title="Tidak ada produk yang cocok"
                    text="Coba kata kunci atau saringan yang lain.">
                    <x-dash.btn :href="route('dashboard.produk')" variant="ghost" icon="bi-arrow-counterclockwise">Reset
                        saringan</x-dash.btn>
                </x-dash.empty>
            @else
                <x-dash.empty icon="bi-box-seam" title="Belum ada produk"
                    text="Tambahkan produk pertama. Cukup nama, harga, foto, dan stok.">
                    <x-dash.btn :href="route('dashboard.produk.create')" variant="primary" icon="bi-plus-lg">Tambah produk</x-dash.btn>
                </x-dash.empty>
            @endif
        </x-dash.card>
    @else
        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($products as $product)
                @php
                    $isClothes = $product->category === 'clothes';
                    $scheduled = $product->published_at && $product->published_at->isFuture();
                    $image = $product->images->first()?->image_path;
                    $colors = $isClothes ? \App\Support\Palette::parse($product->clothes?->color) : [];
                    $catLabel = $isClothes ? 'Pakaian' : $product->accessories?->type_label ?? 'Aksesoris';
                @endphp
                <article id="product-{{ $product->id_product }}"
                    class="flex flex-col overflow-hidden rounded-3xl border border-white/8 bg-zinc-900/50">
                    <div class="relative aspect-4/3 bg-zinc-900">
                        @if ($image)
                            <img src="{{ Storage::url($image) }}" alt="{{ $product->name }}" loading="lazy"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-4xl text-zinc-700"><i
                                    class="bi bi-image" aria-hidden="true"></i></div>
                        @endif
                        <span
                            class="absolute left-3 top-3 rounded-full bg-black/60 px-3 py-1 text-xs font-medium text-white backdrop-blur">{{ $catLabel }}</span>
                        @if ($scheduled)
                            <span
                                class="absolute right-3 top-3 rounded-full bg-sky-400/90 px-3 py-1 text-xs font-semibold text-zinc-950">Tayang
                                {{ $product->published_at->translatedFormat('d M, H:i') }}</span>
                        @elseif (!$product->is_active)
                            <span
                                class="absolute right-3 top-3 rounded-full bg-red-500 px-3 py-1 text-xs font-semibold text-white">Habis</span>
                        @else
                            <span
                                class="absolute right-3 top-3 rounded-full bg-emerald-400/90 px-3 py-1 text-xs font-semibold text-zinc-950">Tersedia</span>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col gap-4 p-5">
                        <div>
                            <h2 class="font-semibold leading-snug text-white">{{ $product->name }}</h2>
                            <div class="mt-1 flex items-center justify-between gap-3">
                                <p class="text-lg font-bold text-white">{{ $rupiah($product->price) }}</p>
                                @if ($colors)
                                    <div class="flex -space-x-1.5">
                                        @foreach (array_slice($colors, 0, 5) as $color)
                                            <span title="{{ $color['name'] }}"
                                                class="h-5 w-5 rounded-full border-2 border-zinc-900"
                                                style="background: {{ $color['css'] }}"></span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-zinc-500">{{ $product->weight }}
                                gram{{ $isClothes && $product->clothes?->material ? ' · ' . $product->clothes->material : '' }}
                            </p>
                        </div>

                        {{-- Ubah stok langsung di sini --}}
                        <form action="{{ route('produk.stock', $product) }}" method="POST"
                            class="rounded-2xl bg-white/4 p-3">
                            @csrf @method('PATCH')
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                                <div class="{{ $isClothes ? 'grid grid-cols-4 gap-2' : 'flex' }} flex-1" data-arrow-nav>
                                    @if ($isClothes)
                                        @foreach ($product->variants as $variant)
                                            <label class="flex min-w-0 flex-col items-center gap-1 text-xs text-zinc-400">
                                                {{ $variant->label }}
                                                <input type="number" name="sizes[{{ $variant->label }}]"
                                                    value="{{ $variant->stock }}" min="0" inputmode="numeric"
                                                    aria-label="Stok ukuran {{ $variant->label }}"
                                                    class="w-full min-w-0 rounded-xl border bg-zinc-950 px-1 py-2 text-center text-sm focus:border-hot focus:outline-none {{ $stockTone($variant->stock) }}">
                                            </label>
                                        @endforeach
                                    @else
                                        <label class="flex w-full flex-col gap-1 text-xs text-zinc-400 sm:w-auto">
                                            Stok
                                            <input type="number" name="stock" value="{{ $product->stock }}"
                                                min="0" inputmode="numeric" aria-label="Stok"
                                                class="w-full rounded-xl border bg-zinc-950 px-3 py-2 text-center text-sm sm:w-24 focus:border-hot focus:outline-none {{ $stockTone((int) $product->stock) }}">
                                        </label>
                                    @endif
                                </div>
                                <x-dash.btn type="submit" variant="soft" size="sm" icon="bi-check2"
                                    class="w-full sm:w-auto">Simpan</x-dash.btn>
                            </div>
                        </form>

                        <div class="mt-auto flex items-center gap-2">
                            <x-dash.btn :href="route('dashboard.produk.edit', $product)" variant="ghost" size="sm" icon="bi-pencil"
                                class="flex-1">Edit</x-dash.btn>
                            <x-dash.btn :href="route('dashboard.produk.create', ['salin' => $product->id_product])" variant="ghost" size="sm" icon="bi-copy"
                                title="Salin jadi produk baru">Salin</x-dash.btn>
                            <form action="{{ route('produk.destroy', $product) }}" method="POST"
                                data-confirm="Hapus &quot;{{ $product->name }}&quot;? Produk ini akan hilang dari toko dan keranjang pembeli. Tindakan ini tidak bisa dibatalkan.">
                                @csrf @method('DELETE')
                                <x-dash.btn type="submit" variant="danger" size="sm" icon="bi-trash"
                                    title="Hapus produk" aria-label="Hapus {{ $product->name }}" />
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    @endif

    <script>
        // Konfirmasi sebelum hapus produk
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmed) return;
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus produk?',
                    text: form.dataset.confirm,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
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

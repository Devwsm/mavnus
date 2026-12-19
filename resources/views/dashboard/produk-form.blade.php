@extends('layouts.dashboard')
@section('title', $product ? 'Edit produk' : 'Produk baru')
@section('content')
    @php
        use App\Support\Palette;

        $isEdit = (bool) $product;
        $ref = $product ?? $source;
        $category = old(
            'category',
            $ref->category ??
                (in_array(request('kategori'), ['clothes', 'accessories'], true) ? request('kategori') : 'clothes'),
        );

        // ---- nilai awal form (urutan: isian lama setelah gagal validasi > data produk > kosong) ----
        $sizeStocks = old('sizes') ?? ($product ? $product->variants->pluck('stock', 'label')->all() : []);

        $colorSource = old('colors') !== null ? implode(', ', (array) old('colors')) : $ref?->clothes?->color ?? '';
        $initialColors = Palette::parse($colorSource);

        $currentMaterial =
            old('material_choice') !== null
                ? (old('material_choice') === Palette::OTHER
                    ? trim((string) old('material_other'))
                    : old('material_choice'))
                : $ref?->clothes?->material ?? '';
        $knownMaterial = in_array($currentMaterial, Palette::materialNames(), true);
        $materialChoice = old(
            'material_choice',
            $currentMaterial === '' ? '' : ($knownMaterial ? $currentMaterial : Palette::OTHER),
        );
        $materialOther = old('material_other', $knownMaterial ? '' : $currentMaterial);

        $accessoryType = old('accessory_type', $ref?->accessories?->type ?? 'keychain');
        $accessoryStock = old('stock', $product && $category === 'accessories' ? $product->stock : '');

        $releaseMode = old('release_mode', $product && $product->is_scheduled ? 'scheduled' : 'now');
        $publishedAt = old(
            'published_at',
            $product && $product->is_scheduled ? $product->published_at->format('Y-m-d\TH:i') : '',
        );

        $formConfig = [
            'colors' => $initialColors,
            'presets' => collect(Palette::COLORS)->map(fn($hex, $name) => ['name' => $name, 'hex' => $hex])->values(),
            'images' => $product
                ? $product->images
                    ->map(fn($img) => ['id' => $img->id_product_image, 'url' => Storage::url($img->image_path)])
                    ->values()
                : [],
            'typeLabels' => ['keychain' => 'Keychain', 'sticker' => 'Sticker', 'totebag' => 'Totebag'],
        ];

        $field =
            'w-full rounded-2xl border border-white/10 bg-zinc-950 px-4 py-3 text-base text-white placeholder:text-zinc-600 focus:border-hot focus:outline-none focus:ring-4 focus:ring-hot/15';
        $sectionTitle = 'text-base font-semibold text-white';
        $hint = 'text-xs text-zinc-500';
    @endphp

    <x-dash.page :title="$isEdit ? 'Edit produk' : 'Produk baru'" :subtitle="$isEdit
        ? 'Ubah detail produk. Perubahan langsung tampil di toko setelah disimpan.'
        : 'Isi data produk di kiri, hasilnya langsung terlihat di kanan. Yang perlu diisi cuma nama, harga, berat, dan stok.'" :back="route('dashboard.produk')" backLabel="Semua produk" />

    @if ($source)
        <p
            class="mb-4 flex items-start gap-2 rounded-2xl border border-sky-400/20 bg-sky-400/8 px-4 py-3 text-sm text-sky-100">
            <i class="bi bi-copy mt-0.5" aria-hidden="true"></i>
            <span>Data disalin dari <strong>{{ $source->name }}</strong> (tanpa foto dan stok). Ganti nama, warna, atau
                foto, lalu simpan.</span>
        </p>
    @endif

    <script type="application/json" id="form-config">@json($formConfig, JSON_HEX_TAG | JSON_HEX_AMP)</script>

    <form id="product-form" method="POST" enctype="multipart/form-data" novalidate
        action="{{ $isEdit ? route('produk.update', $product) : route('produk.store') }}"
        class="grid gap-6 lg:grid-cols-5 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-4 lg:col-span-3">

            {{-- 1. Jenis produk --}}
            <x-dash.card>
                <h2 class="{{ $sectionTitle }}">Jenis produk</h2>
                @if ($isEdit)
                    <input type="hidden" name="category" value="{{ $category }}">
                    <div class="mt-3 flex flex-col items-start gap-2 sm:flex-row sm:items-center sm:gap-3">
                        <p class="inline-flex items-center gap-2 rounded-full bg-white/8 px-4 py-2 text-sm text-zinc-200">
                            <i class="bi {{ $category === 'clothes' ? 'bi-handbag' : 'bi-box-seam' }}"
                                aria-hidden="true"></i>
                            {{ $category === 'clothes' ? 'Pakaian' : 'Aksesoris' }}
                        </p>
                        <p class="text-sm text-zinc-500">Jenis tidak bisa diganti setelah produk dibuat.</p>
                    </div>
                @else
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        @foreach (['clothes' => ['Pakaian', 'Kaos, hoodie, jaket (punya ukuran)', 'bi-handbag'], 'accessories' => ['Aksesoris', 'Keychain, sticker, totebag', 'bi-box-seam']] as $value => [$label, $desc, $icon])
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="{{ $value }}" class="peer sr-only"
                                    @checked($category === $value)>
                                <span
                                    class="flex h-full flex-col gap-1 rounded-2xl border border-white/10 bg-zinc-950 p-4 transition peer-checked:border-hot peer-checked:bg-hot/10 peer-focus-visible:ring-4 peer-focus-visible:ring-hot/20">
                                    <i class="bi {{ $icon }} text-xl text-zinc-300" aria-hidden="true"></i>
                                    <span class="font-semibold text-white">{{ $label }}</span>
                                    <span class="text-xs text-zinc-500">{{ $desc }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </x-dash.card>

            {{-- 2. Data dasar --}}
            <x-dash.card>
                <h2 class="{{ $sectionTitle }} mb-4">Data dasar</h2>
                <div class="flex flex-col gap-4">
                    <x-dash.input name="name" label="Nama produk" :value="$ref?->name"
                        placeholder="Contoh: Kaos Indonesian Bounce" maxlength="255" autocomplete="off" />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-dash.input name="price" label="Harga" type="number" :value="$ref?->price" prefix="Rp"
                            placeholder="175000" min="0" step="1000" inputmode="numeric" />
                        <x-dash.input name="weight" label="Berat" type="number" :value="$ref?->weight" suffix="gram"
                            placeholder="250" min="1" inputmode="numeric"
                            hint="Dipakai untuk menghitung ongkos kirim." />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="f-description" class="text-sm font-medium text-zinc-200">Deskripsi <span
                                class="font-normal text-zinc-500">(boleh dikosongkan)</span></label>
                        <textarea id="f-description" name="description" rows="3"
                            placeholder="Ceritakan singkat soal produk ini: desain, bahan, atau cara pakainya." class="{{ $field }}">{{ old('description', $ref?->description) }}</textarea>
                        @error('description')
                            <p class="text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </x-dash.card>

            {{-- 3. Foto --}}
            <x-dash.card>
                <h2 class="{{ $sectionTitle }}">Foto produk</h2>
                <p class="{{ $hint }} mt-1">Maksimal 8 foto, tiap foto 5MB. Foto pertama jadi foto utama di toko.
                </p>

                @if ($isEdit && $product->images->isNotEmpty())
                    <p class="mt-4 text-sm font-medium text-zinc-200">Foto saat ini</p>
                    <div class="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-5">
                        @foreach ($product->images as $image)
                            <label
                                class="group relative aspect-square cursor-pointer overflow-hidden rounded-2xl bg-zinc-900"
                                title="Klik untuk menandai foto ini dihapus">
                                <input type="checkbox" name="delete_images[]" value="{{ $image->id_product_image }}"
                                    class="peer sr-only existing-image">
                                <img src="{{ Storage::url($image->image_path) }}" alt=""
                                    class="h-full w-full object-cover transition peer-checked:opacity-30">
                                <span
                                    class="absolute inset-x-0 bottom-0 bg-black/60 py-1 text-center text-xs text-zinc-200 peer-checked:bg-red-600 peer-checked:text-white">
                                    <span class="group-has-checked:hidden"><i class="bi bi-trash3"
                                            aria-hidden="true"></i> Hapus</span>
                                    <span class="hidden group-has-checked:inline">Akan dihapus</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <label id="dropzone" for="images-input"
                    class="mt-4 flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 border-dashed border-white/15 bg-zinc-950 px-4 py-8 text-center transition hover:border-white/30">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/8 text-xl text-zinc-300"><i
                            class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                    <span class="font-medium text-white">Pilih foto atau seret ke sini</span>
                    <span class="{{ $hint }}">JPG, PNG, atau WebP. Otomatis dikecilkan supaya toko tetap
                        cepat.</span>
                </label>
                <input id="images-input" type="file" name="images[]" accept="image/*" multiple class="sr-only">
                <p id="image-note" class="mt-2 hidden text-sm text-amber-300"></p>
                <div id="new-images" class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-5"></div>
                @error('images')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </x-dash.card>

            {{-- 4a. Detail pakaian --}}
            <div data-for="clothes" class="flex flex-col gap-4">
                <x-dash.card>
                    <h2 class="{{ $sectionTitle }}">Warna</h2>
                    <p class="{{ $hint }} mt-1">Ketuk warna yang tersedia. Bisa lebih dari satu. Tidak ada di
                        daftar? Buat sendiri di bawah.</p>

                    <div class="mt-4 flex flex-wrap gap-2.5" id="color-presets">
                        @foreach (Palette::COLORS as $name => $hex)
                            <button type="button" data-preset data-name="{{ $name }}"
                                data-hex="{{ $hex }}" aria-pressed="false" title="{{ $name }}"
                                class="group relative flex h-11 w-11 items-center justify-center rounded-full border border-white/20 transition hover:scale-105 aria-pressed:ring-2 aria-pressed:ring-white aria-pressed:ring-offset-2 aria-pressed:ring-offset-zinc-900"
                                style="background: {{ $hex }}">
                                <i class="bi bi-check-lg text-lg opacity-0 group-aria-pressed:opacity-100 {{ in_array($name, ['Putih', 'Cream', 'Kuning'], true) ? 'text-zinc-900' : 'text-white' }}"
                                    aria-hidden="true"></i>
                                <span class="sr-only">{{ $name }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-wrap items-end gap-3 rounded-2xl bg-white/4 p-3">
                        <div class="flex flex-col gap-1">
                            <label for="custom-color" class="text-xs text-zinc-400">Warna sendiri</label>
                            <input id="custom-color" type="color" value="#2147f0"
                                class="h-11 w-14 cursor-pointer rounded-xl border border-white/10 bg-zinc-950 p-1">
                        </div>
                        <div class="flex min-w-40 flex-1 flex-col gap-1">
                            <label for="custom-color-name" class="text-xs text-zinc-400">Namanya</label>
                            <input id="custom-color-name" type="text" maxlength="30" placeholder="Contoh: Sage Green"
                                class="w-full rounded-xl border border-white/10 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder:text-zinc-600 focus:border-hot focus:outline-none">
                        </div>
                        <x-dash.btn id="add-custom-color" variant="soft" icon="bi-plus-lg">Tambah</x-dash.btn>
                    </div>

                    <p class="mt-4 text-sm font-medium text-zinc-200">Warna dipilih</p>
                    <div id="color-chips" class="mt-2 flex flex-wrap gap-2"></div>
                    <div id="color-hidden"></div>
                    @error('color')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </x-dash.card>

                <x-dash.card>
                    <h2 class="{{ $sectionTitle }}">Bahan</h2>
                    <div class="mt-3 flex flex-col gap-3">
                        <label for="material_choice" class="sr-only">Bahan</label>
                        <select id="material_choice" name="material_choice" class="{{ $field }}">
                            <option value="">Pilih bahan…</option>
                            @foreach (Palette::MATERIALS as $group => $items)
                                <optgroup label="{{ $group }}">
                                    @foreach ($items as $item)
                                        <option value="{{ $item }}" @selected($materialChoice === $item)>
                                            {{ $item }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                            <option value="{{ Palette::OTHER }}" @selected($materialChoice === Palette::OTHER)>Lainnya (tulis sendiri)
                            </option>
                        </select>
                        <div id="material-other-wrap" class="{{ $materialChoice === Palette::OTHER ? '' : 'hidden' }}">
                            <label for="material_other" class="sr-only">Nama bahan</label>
                            <input id="material_other" type="text" name="material_other"
                                value="{{ $materialOther }}" maxlength="100"
                                placeholder="Tulis nama bahannya, contoh: Cotton Twill 270gsm"
                                class="{{ $field }}">
                        </div>
                    </div>
                    @error('material')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </x-dash.card>

                <x-dash.card>
                    <h2 class="{{ $sectionTitle }}">Ukuran &amp; stok</h2>
                    <p class="{{ $hint }} mt-1">Isi jumlah stok di ukuran yang dijual. <strong
                            class="text-zinc-300">Kosongkan</strong> ukuran yang tidak ada. Isi <strong
                            class="text-zinc-300">0</strong> kalau ukurannya ada tapi sedang habis.</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4" data-arrow-nav>
                        @foreach (['S', 'M', 'L', 'XL'] as $size)
                            <label class="flex flex-col gap-1.5">
                                <span class="text-sm font-semibold text-zinc-200">{{ $size }}</span>
                                <input type="number" name="sizes[{{ $size }}]"
                                    value="{{ $sizeStocks[$size] ?? '' }}" min="0" inputmode="numeric"
                                    placeholder="Kosong"
                                    class="size-input w-full rounded-2xl border border-white/10 bg-zinc-950 px-4 py-3 text-center text-lg font-semibold text-white placeholder:text-sm placeholder:font-normal placeholder:text-zinc-600 focus:border-hot focus:outline-none focus:ring-4 focus:ring-hot/15">
                            </label>
                        @endforeach
                    </div>
                    @error('variants')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                    @error('variants.*.size')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                    @error('variants.*.stock')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                    @if ($isEdit)
                        <p class="mt-3 text-xs text-amber-300/90"><i class="bi bi-info-circle" aria-hidden="true"></i>
                            Mengosongkan ukuran yang sebelumnya ada akan menghapus ukuran itu dari toko dan dari keranjang
                            pembeli.</p>
                    @endif
                </x-dash.card>
            </div>

            {{-- 4b. Detail aksesoris --}}
            <div data-for="accessories">
                <x-dash.card>
                    <h2 class="{{ $sectionTitle }} mb-4">Tipe &amp; stok</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="f-accessory_type" class="text-sm font-medium text-zinc-200">Tipe aksesoris</label>
                            <select id="f-accessory_type" name="accessory_type" class="{{ $field }}">
                                @foreach (['keychain' => 'Keychain', 'sticker' => 'Sticker', 'totebag' => 'Totebag'] as $value => $label)
                                    <option value="{{ $value }}" @selected($accessoryType === $value)>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('accessory_type')
                                <p class="text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <x-dash.input name="stock" label="Stok" type="number" :value="$accessoryStock" suffix="pcs"
                            min="0" inputmode="numeric" placeholder="0" hint="Isi 0 kalau sedang habis." />
                    </div>
                </x-dash.card>
            </div>

            {{-- 5. Jadwal tayang --}}
            <x-dash.card>
                <h2 class="{{ $sectionTitle }}">Kapan tayang di toko?</h2>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach (['now' => ['Langsung tayang', 'Muncul di toko begitu disimpan'], 'scheduled' => ['Jadwalkan', 'Tayang otomatis, maksimal 7 hari lagi']] as $value => [$label, $desc])
                        <label class="cursor-pointer">
                            <input type="radio" name="release_mode" value="{{ $value }}" class="peer sr-only"
                                @checked($releaseMode === $value)>
                            <span
                                class="flex h-full flex-col gap-0.5 rounded-2xl border border-white/10 bg-zinc-950 p-4 transition peer-checked:border-hot peer-checked:bg-hot/10 peer-focus-visible:ring-4 peer-focus-visible:ring-hot/20">
                                <span class="font-semibold text-white">{{ $label }}</span>
                                <span class="text-xs text-zinc-500">{{ $desc }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <div id="schedule-wrap" class="mt-4 {{ $releaseMode === 'scheduled' ? '' : 'hidden' }}">
                    <label for="f-published_at" class="text-sm font-medium text-zinc-200">Tanggal &amp; jam tayang</label>
                    <input id="f-published_at" type="datetime-local" name="published_at" value="{{ $publishedAt }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}" max="{{ now()->addDays(7)->format('Y-m-d\T23:59') }}"
                        class="{{ $field }} mt-1.5">
                    @error('published_at')
                        <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                @error('release_mode')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </x-dash.card>

            {{-- Tombol simpan --}}
            <div
                class="sticky bottom-20 z-10 flex items-center gap-3 rounded-3xl border border-white/10 bg-zinc-900/95 p-3 backdrop-blur lg:bottom-4">
                <x-dash.btn type="submit" id="save-btn" variant="primary" size="lg" icon="bi-check2-circle"
                    class="flex-1"><span class="sm:hidden">Simpan</span><span
                        class="hidden sm:inline">{{ $isEdit ? 'Simpan perubahan' : 'Simpan produk' }}</span></x-dash.btn>
                <x-dash.btn :href="route('dashboard.produk')" variant="ghost" size="lg">Batal</x-dash.btn>
            </div>
        </div>

        {{-- ===== Pratinjau langsung ===== --}}
        <aside class="lg:col-span-2 lg:sticky lg:top-24" aria-label="Pratinjau tampilan di toko">
            <p class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span> Pratinjau di toko
            </p>
            <div class="overflow-hidden rounded-3xl border border-white/10 bg-zinc-900/70">
                <div class="relative aspect-square bg-zinc-900">
                    <img id="pv-image" alt="" class="hidden h-full w-full object-cover">
                    <div id="pv-placeholder" class="flex h-full flex-col items-center justify-center gap-2 text-zinc-600">
                        <i class="bi bi-image text-5xl" aria-hidden="true"></i>
                        <span class="text-sm">Foto belum dipilih</span>
                    </div>
                    <span id="pv-cat"
                        class="absolute left-3 top-3 rounded-full bg-black/60 px-3 py-1 text-xs font-medium text-white backdrop-blur"></span>
                    <span id="pv-when"
                        class="absolute right-3 top-3 rounded-full bg-emerald-400/90 px-3 py-1 text-xs font-semibold text-zinc-950"></span>
                </div>
                <div class="flex flex-col gap-4 p-5">
                    <div>
                        <p id="pv-name" class="text-lg font-bold leading-snug text-white">Nama produk</p>
                        <p id="pv-price" class="mt-0.5 text-xl font-bold text-zinc-100">Rp0</p>
                    </div>
                    <dl class="flex flex-col gap-3 border-t border-white/8 pt-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-500">Berat</dt>
                            <dd id="pv-weight" class="text-zinc-200">-</dd>
                        </div>
                        <div data-for="clothes" class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-zinc-500">Warna</dt>
                                <dd id="pv-colors" class="flex flex-wrap justify-end gap-1.5"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500">Bahan</dt>
                                <dd id="pv-material" class="text-right text-zinc-200">-</dd>
                            </div>
                            <div class="flex flex-col gap-2">
                                <dt class="text-zinc-500">Ukuran &amp; stok</dt>
                                <dd id="pv-sizes" class="flex flex-wrap gap-1.5"></dd>
                            </div>
                        </div>
                        <div data-for="accessories" class="flex justify-between gap-4">
                            <dt class="text-zinc-500">Stok</dt>
                            <dd id="pv-stock" class="text-zinc-200">-</dd>
                        </div>
                    </dl>
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-500">Tampilan asli di toko bisa sedikit berbeda, tapi isi dan urutannya sama.
            </p>
        </aside>
    </form>

    @if ($isEdit)
        <form action="{{ route('produk.destroy', $product) }}" method="POST" class="mt-10 border-t border-white/8 pt-6"
            data-confirm="Hapus &quot;{{ $product->name }}&quot;? Produk ini akan hilang dari toko dan keranjang pembeli. Tindakan ini tidak bisa dibatalkan.">
            @csrf @method('DELETE')
            <p class="mb-3 text-sm text-zinc-500">Tidak dijual lagi?</p>
            <x-dash.btn type="submit" variant="danger" icon="bi-trash">Hapus produk ini</x-dash.btn>
        </form>
    @endif

    <script>
        (() => {
            const $ = (s, r = document) => r.querySelector(s);
            const $$ = (s, r = document) => [...r.querySelectorAll(s)];
            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));
            const cfg = JSON.parse($('#form-config').textContent);
            const form = $('#product-form');
            const rupiah = (n) => 'Rp' + new Intl.NumberFormat('id-ID').format(n || 0);

            // ---------- Jenis produk ----------
            const catInputs = $$('input[name="category"]');
            const currentCategory = () => {
                const checked = catInputs.find((i) => i.type === 'radio' && i.checked);
                return checked ? checked.value : (catInputs[0]?.value || 'clothes');
            };

            function syncCategory() {
                const cat = currentCategory();
                $$('[data-for]').forEach((el) => {
                    const show = el.dataset.for === cat;
                    el.style.display = show ? '' : 'none';
                    // Kolom kategori yang tidak dipilih dimatikan supaya tidak ikut terkirim (kosong) ke server
                    $$('input, select, textarea', el).forEach((field) => {
                        field.disabled = !show;
                    });
                });
                updatePreview();
            }
            catInputs.forEach((i) => i.addEventListener('change', syncCategory));

            // ---------- Warna ----------
            let colors = cfg.colors.map((c) => ({
                name: c.name,
                hex: c.hex,
                css: c.css
            }));
            const MAX_COLORS = 8;

            function renderColors() {
                $('#color-hidden').innerHTML = colors.map((c) =>
                        `<input type="hidden" name="colors[]" value="${esc(c.hex ? c.name + ' ' + c.hex : c.name)}">`)
                    .join('');
                $('#color-chips').innerHTML = colors.length ?
                    colors.map((c, i) => `<span class="inline-flex items-center gap-2 rounded-full bg-white/8 py-1.5 pl-2 pr-1.5 text-sm text-zinc-100">
                        <span class="h-4 w-4 rounded-full border border-white/20" style="background:${esc(c.css)}"></span>${esc(c.name)}
                        <button type="button" data-remove-color="${i}" class="flex h-6 w-6 items-center justify-center rounded-full text-zinc-400 hover:bg-white/10 hover:text-white" aria-label="Hapus warna ${esc(c.name)}"><i class="bi bi-x-lg text-xs"></i></button>
                    </span>`).join('') :
                    '<span class="text-sm text-zinc-500">Belum ada warna dipilih</span>';
                $$('[data-preset]').forEach((b) => b.setAttribute('aria-pressed',
                    colors.some((c) => c.hex && c.hex.toLowerCase() === b.dataset.hex.toLowerCase()) ? 'true' :
                    'false'));
                updatePreview();
            }

            function addColor(color) {
                if (colors.length >= MAX_COLORS) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Maksimal ' + MAX_COLORS + ' warna',
                        customClass: {
                            confirmButton: 'mv-btn mv-btn--hot'
                        }
                    });
                    return;
                }
                colors.push(color);
                renderColors();
            }
            $('#color-presets').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-preset]');
                if (!btn) return;
                const idx = colors.findIndex((c) => c.hex && c.hex.toLowerCase() === btn.dataset.hex
                    .toLowerCase());
                if (idx >= 0) {
                    colors.splice(idx, 1);
                    renderColors();
                } else addColor({
                    name: btn.dataset.name,
                    hex: btn.dataset.hex,
                    css: btn.dataset.hex
                });
            });
            $('#color-chips').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-remove-color]');
                if (!btn) return;
                colors.splice(Number(btn.dataset.removeColor), 1);
                renderColors();
            });
            $('#add-custom-color').addEventListener('click', () => {
                const hex = $('#custom-color').value;
                // Nama hanya huruf, angka, spasi, titik, strip (sesuai aturan penyimpanan warna)
                let name = $('#custom-color-name').value.replace(/[^\p{L}\p{N}\s.\-]/gu, '').trim();
                if (!name) name = 'Warna ' + (colors.length + 1);
                addColor({
                    name,
                    hex,
                    css: hex
                });
                $('#custom-color-name').value = '';
            });

            // ---------- Bahan ----------
            const matSel = $('#material_choice');
            const materialText = () => matSel.value === '__other' ? $('#material_other').value.trim() : matSel.value;
            matSel.addEventListener('change', () => {
                $('#material-other-wrap').classList.toggle('hidden', matSel.value !== '__other');
                if (matSel.value === '__other') $('#material_other').focus();
                updatePreview();
            });
            $('#material_other').addEventListener('input', updatePreview);

            // ---------- Foto ----------
            const fileInput = $('#images-input');
            const dropzone = $('#dropzone');
            const MAX_IMAGES = 8;
            let newFiles = [];
            let objectUrls = [];
            const keptExisting = () => cfg.images.filter((img) => !$(`input.existing-image[value="${img.id}"]`)
                ?.checked);

            function syncFileInput() {
                const dt = new DataTransfer();
                newFiles.forEach((f) => dt.items.add(f));
                fileInput.files = dt.files;
            }

            function addFiles(list) {
                const note = $('#image-note');
                note.classList.add('hidden');
                for (const file of list) {
                    if (!file.type.startsWith('image/')) continue;
                    if (keptExisting().length + newFiles.length >= MAX_IMAGES) {
                        note.textContent = 'Maksimal ' + MAX_IMAGES +
                            ' foto per produk. Foto selebihnya tidak ditambahkan.';
                        note.classList.remove('hidden');
                        break;
                    }
                    newFiles.push(file);
                }
                syncFileInput();
                renderNewImages();
            }

            function renderNewImages() {
                objectUrls.forEach((u) => URL.revokeObjectURL(u));
                objectUrls = newFiles.map((f) => URL.createObjectURL(f));
                $('#new-images').innerHTML = newFiles.map((f, i) => `
                <div class="group relative aspect-square overflow-hidden rounded-2xl bg-zinc-900">
                    <img src="${objectUrls[i]}" alt="" class="h-full w-full object-cover">
                    <button type="button" data-remove-image="${i}" aria-label="Buang foto ${esc(f.name)}"
                        class="absolute right-1.5 top-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-black/70 text-white hover:bg-red-600"><i class="bi bi-x-lg text-xs"></i></button>
                </div>`).join('');
                updatePreview();
            }
            fileInput.addEventListener('change', () => addFiles([...fileInput.files]));
            $('#new-images').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-remove-image]');
                if (!btn) return;
                newFiles.splice(Number(btn.dataset.removeImage), 1);
                syncFileInput();
                renderNewImages();
            });
            ['dragover', 'dragenter'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
                e.preventDefault();
                dropzone.classList.add('border-hot');
            }));
            ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-hot');
            }));
            dropzone.addEventListener('drop', (e) => addFiles([...e.dataTransfer.files]));
            $$('input.existing-image').forEach((c) => c.addEventListener('change', updatePreview));

            // ---------- Jadwal ----------
            const releaseInputs = $$('input[name="release_mode"]');
            const releaseMode = () => (releaseInputs.find((i) => i.checked) || {}).value || 'now';
            releaseInputs.forEach((i) => i.addEventListener('change', () => {
                $('#schedule-wrap').classList.toggle('hidden', releaseMode() !== 'scheduled');
                updatePreview();
            }));
            $('#f-published_at').addEventListener('input', updatePreview);

            // ---------- Pratinjau langsung ----------
            function updatePreview() {
                const cat = currentCategory();
                $('#pv-name').textContent = $('#f-name').value.trim() || 'Nama produk';
                $('#pv-price').textContent = rupiah(parseInt($('#f-price').value, 10) || 0);
                const weight = parseInt($('#f-weight').value, 10);
                $('#pv-weight').textContent = weight ? weight + ' gram' : '-';
                $('#pv-cat').textContent = cat === 'clothes' ? 'Pakaian' : (cfg.typeLabels[$('#f-accessory_type')
                    .value] || 'Aksesoris');

                // foto utama: foto lama yang masih dipakai, kalau tidak ada pakai foto baru pertama
                const existing = keptExisting()[0];
                const cover = existing ? existing.url : (objectUrls[0] || null);
                const img = $('#pv-image');
                img.classList.toggle('hidden', !cover);
                $('#pv-placeholder').style.display = cover ? 'none' : '';
                if (cover) img.src = cover;

                // jadwal
                const when = $('#pv-when');
                const at = $('#f-published_at').value;
                if (releaseMode() === 'scheduled' && at) {
                    const d = new Date(at);
                    when.textContent = 'Tayang ' + d.toLocaleString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    when.className = when.className.replace(/bg-\S+/, 'bg-sky-400/90');
                } else {
                    when.textContent = releaseMode() === 'scheduled' ? 'Belum ada jadwal' : 'Langsung tayang';
                    when.className = when.className.replace(/bg-\S+/, releaseMode() === 'scheduled' ?
                        'bg-amber-400/90' : 'bg-emerald-400/90');
                }

                if (cat === 'clothes') {
                    $('#pv-colors').innerHTML = colors.length ?
                        colors.map((c) =>
                            `<span title="${esc(c.name)}" class="h-5 w-5 rounded-full border border-white/25" style="background:${esc(c.css)}"></span>`
                            ).join('') :
                        '<span class="text-zinc-500">-</span>';
                    $('#pv-material').textContent = materialText() || '-';
                    const sizes = $$('.size-input').filter((i) => i.value !== '').map((i) => {
                        const label = i.name.match(/\[(.+)\]/)[1];
                        const n = parseInt(i.value, 10) || 0;
                        return n > 0 ?
                            `<span class="rounded-full bg-white/8 px-3 py-1 text-xs text-zinc-100">${label} · ${n}</span>` :
                            `<span class="rounded-full bg-red-500/15 px-3 py-1 text-xs text-red-300">${label} · habis</span>`;
                    });
                    $('#pv-sizes').innerHTML = sizes.length ? sizes.join('') :
                        '<span class="text-zinc-500">Belum ada ukuran</span>';
                } else {
                    const s = $('#f-stock').value;
                    $('#pv-stock').textContent = s === '' ? 'Belum diisi' : (parseInt(s, 10) > 0 ? parseInt(s, 10) +
                        ' pcs' : 'Habis');
                }
            }
            ['#f-name', '#f-price', '#f-weight', '#f-stock', '#f-accessory_type'].forEach((sel) => $(sel)
                ?.addEventListener('input', updatePreview));
            $('#f-accessory_type').addEventListener('change', updatePreview);
            $$('.size-input').forEach((i) => i.addEventListener('input', updatePreview));

            // ---------- Cek sederhana sebelum kirim ----------
            form.addEventListener('submit', (e) => {
                const problems = [];
                if (!$('#f-name').value.trim()) problems.push('Nama produk belum diisi.');
                if ($('#f-price').value === '') problems.push('Harga belum diisi.');
                if (!parseInt($('#f-weight').value, 10)) problems.push('Berat belum diisi.');
                if (currentCategory() === 'clothes') {
                    if (colors.length === 0) problems.push('Pilih minimal satu warna.');
                    if (!materialText()) problems.push('Bahan belum dipilih atau ditulis.');
                    if (!$$('.size-input').some((i) => i.value !== '')) problems.push(
                        'Isi stok minimal satu ukuran.');
                } else if ($('#f-stock').value === '') {
                    problems.push('Stok belum diisi (isi 0 kalau habis).');
                }
                if (problems.length) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'info',
                        title: 'Sedikit lagi',
                        html: '<ul style="text-align:left">' + problems.map((p) => '<li>' + esc(p) +
                            '</li>').join('') + '</ul>',
                        confirmButtonText: 'Oke',
                        customClass: {
                            confirmButton: 'mv-btn mv-btn--hot'
                        },
                    });
                    return;
                }
                const btn = $('#save-btn');
                btn.disabled = true;
                btn.lastChild.textContent = ' Menyimpan…';
            });

            // ---------- Hapus produk (halaman edit) ----------
            $$('form[data-confirm]').forEach((f) => f.addEventListener('submit', (e) => {
                if (f.dataset.confirmed) return;
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus produk?',
                    text: f.dataset.confirm,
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
                        f.dataset.confirmed = '1';
                        f.submit();
                    }
                });
            }));

            renderColors();
            renderNewImages();
            syncCategory();
        })();
    </script>
@endsection

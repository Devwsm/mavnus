@php
    $isClothes = $product->category === 'clothes';
    $catLabel = $isClothes ? __('site.nav.clothes') : __('site.nav.accessories');
    $catRoute = $isClothes ? route('clothes') : route('accessoris');
@endphp
<section class="w-full max-w-400 px-4 md:px-8 lg:px-12 pb-16" style="padding-top: calc(var(--hh) + 1.25rem);">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-muted mb-5">
        <a href="{{ route('home') }}" class="hover:text-ink">{{ __('site.nav.home') }}</a>
        <i class="bi bi-chevron-right text-xs" aria-hidden="true"></i>
        <a href="{{ $catRoute }}" class="hover:text-ink">{{ $catLabel }}</a>
    </nav>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-14 items-start">
        <!-- Galeri -->
        <div class="flex flex-col gap-3 md:sticky" style="top: calc(var(--hh) + 1rem);">
            <button type="button" onclick="openGallery(0)"
                aria-label="{{ __('site.product.view_larger', ['name' => $product->name]) }}"
                class="relative w-full aspect-square bg-band overflow-hidden rounded-4xl cursor-zoom-in group">
                <img id="mainImage"
                    src="{{ $product->images->first() ? Storage::url($product->images->first()->image_path) : '' }}"
                    alt="{{ $product->name }}" width="800" height="800"
                    class="absolute inset-0 w-full h-full object-contain p-4" loading="eager" fetchpriority="high"
                    decoding="async" />
                <span class="absolute bottom-4 right-4 bg-ink text-white text-xs font-bold px-3 py-1.5 rounded-full opacity-100 md:opacity-0 group-hover:opacity-100 transition">
                    <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i> {{ __('site.product.view_all_photos') }}
                </span>
            </button>
            @if ($product->images->count() > 1)
                <div class="flex gap-3 overflow-x-auto no-scrollbar">
                    @foreach ($product->images->skip(1) as $index => $image)
                        <button type="button" onclick="openGallery({{ $index }})"
                            aria-label="{{ __('site.product.view_photo', ['number' => $index + 1]) }}"
                            class="relative w-20 h-20 shrink-0 bg-band rounded-2xl overflow-hidden border-2 border-transparent hover:border-ink transition">
                            <img src="{{ Storage::url($image->image_path) }}"
                                alt="{{ __('site.product.photo_alt', ['name' => $product->name, 'number' => $index + 1]) }}"
                                width="80" height="80" loading="lazy" decoding="async"
                                class="absolute inset-0 w-full h-full object-contain" />
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
        <!-- Info produk -->
        <div class="flex flex-col gap-6 mv-panel p-6 md:p-8">
            <div class="flex flex-col gap-3">
                <span class="mv-chip w-fit bg-hot! border-hot! text-white min-h-8! text-xs">{{ $catLabel }}</span>
                <h1 class="mv-display text-4xl md:text-5xl">{{ $product->name }}</h1>
                <p class="mv-display text-3xl text-cobalt-ink">{{ $product->formatted_price }}</p>
            </div>
            <p class="text-base text-muted leading-relaxed">
                {{ $product->description ?: __('site.product.no_description') }}
            </p>
            @if ($isClothes)
                <dl class="flex flex-wrap gap-2 text-sm">
                    {{-- Satu chip per warna (produk bisa punya beberapa warna) --}}
                    @foreach (\App\Support\Palette::parse($product->clothes->color) as $colorItem)
                        <div class="mv-chip min-h-9! cursor-default hover:border-line!">
                            <span class="w-3.5 h-3.5 rounded-full border border-line" style="background: {{ $colorItem['css'] }}"></span>
                            <dt class="sr-only">{{ __('site.product.color') }}</dt><dd>{{ $colorItem['name'] }}</dd>
                        </div>
                    @endforeach
                    <div class="mv-chip min-h-9! cursor-default hover:border-line!">
                        <dt class="text-muted">{{ __('site.product.material') }}</dt><dd>{{ $product->clothes->material }}</dd>
                    </div>
                </dl>
                <!-- Ukuran -->
                <div class="flex flex-col gap-3">
                    <span class="text-sm font-bold">{{ __('site.product.select_size') }}</span>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($product->variants as $variant)
                            <button type="button"
                                onclick="toggleSize('{{ $variant->label }}', {{ $variant->stock }}, {{ $variant->id_variant }})"
                                data-size="{{ $variant->label }}"
                                class="size-btn min-h-12 min-w-12 px-4 py-2 border-2 border-gray-300 bg-white text-gray-900 rounded-full text-sm font-bold hover:border-ink transition {{ $variant->stock === 0 ? 'opacity-40 cursor-not-allowed line-through' : '' }}"
                                @disabled($variant->stock === 0)>
                                {{ $variant->label }}
                            </button>
                        @endforeach
                    </div>
                    <p id="size-message" role="alert" class="text-sm text-brick font-semibold"></p>
                    <p id="stock-message" aria-live="polite" class="text-sm text-muted"></p>
                </div>
                <!-- Ukuran selesai -->
            @else
                <!-- Aksesori: tanpa varian ukuran, stok langsung di produk -->
                <div class="mv-chip w-fit min-h-9! cursor-default hover:border-line!">
                    <span class="text-muted">{{ __('site.product.type') }}</span>
                    <span>{{ optional($product->accessories)->type_label ?? '-' }}</span>
                </div>
                <div class="flex flex-col gap-2">
                    <p id="size-message" class="text-sm text-brick font-semibold"></p>
                    <p id="stock-message" class="text-sm text-muted">
                        @if ($product->stock > 0)
                            {{ __('site.product.stock_available', ['count' => $product->stock]) }}
                        @else
                            {{ __('site.product.out_of_stock') }}
                        @endif
                    </p>
                </div>
            @endif
            <!-- Jumlah + tambah ke keranjang -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div id="qty-wrapper" class="mv-stepper w-fit opacity-50 self-start sm:self-auto">
                    <button id="qty-minus" type="button" disabled aria-label="{{ __('site.product.decrease') }}">&minus;</button>
                    <input id="qty-input" type="number" min="1" max="1" value="1" disabled
                        aria-label="{{ __('site.product.quantity') }}"
                        class="w-12 text-center font-bold bg-transparent outline-none disabled:cursor-not-allowed" />
                    <button id="qty-plus" type="button" disabled aria-label="{{ __('site.product.increase') }}">+</button>
                </div>
                <button id="addToCartBtn" type="button" disabled
                    class="mv-btn mv-btn--ink flex-1 min-h-14! disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('site.product.choose_size') }}
                </button>
            </div>
            <ul class="grid gap-2 pt-5 border-t border-line text-sm text-muted">
                <li class="flex items-center gap-2.5"><i class="bi bi-truck text-lg text-ink" aria-hidden="true"></i>{{ __('site.product.perk_shipping') }}</li>
                <li class="flex items-center gap-2.5"><i class="bi bi-patch-check text-lg text-ink" aria-hidden="true"></i>{{ __('site.product.perk_official') }}</li>
                <li class="flex items-center gap-2.5"><i class="bi bi-arrow-repeat text-lg text-ink" aria-hidden="true"></i>{{ __('site.product.perk_exchange') }}</li>
            </ul>
        </div>
    </div>
</section>
{{-- Modal Galeri Foto --}}
@if ($product->images->count() > 0)
    <div id="galleryModal" role="dialog" aria-modal="true"
        aria-label="{{ __('site.product.gallery_label', ['name' => $product->name]) }}"
        class="hidden fixed inset-0 z-100 items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/90" onclick="closeGallery()"></div>

        <button type="button" onclick="closeGallery()" aria-label="{{ __('site.product.close') }}"
            class="absolute top-5 right-5 text-white text-2xl w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 transition z-10">
            <i class="bi bi-x-lg"></i>
        </button>

        @if ($product->images->count() > 1)
            <button type="button" onclick="navigateGallery(-1)" aria-label="{{ __('site.product.prev_photo') }}"
                class="absolute left-3 md:left-8 top-1/2 -translate-y-1/2 text-white text-2xl w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 transition z-10">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" onclick="navigateGallery(1)" aria-label="{{ __('site.product.next_photo') }}"
                class="absolute right-3 md:right-8 top-1/2 -translate-y-1/2 text-white text-2xl w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 transition z-10">
                <i class="bi bi-chevron-right"></i>
            </button>
        @endif

        <div class="relative w-full max-w-3xl aspect-square">
            <img id="galleryImage" src="" alt="{{ $product->name }}" width="800" height="800"
                class="w-full h-full object-contain">
        </div>

        @if ($product->images->count() > 1)
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/70 text-sm">
                <span id="galleryCounter"></span>
            </div>
        @endif
    </div>
@endif

<script>
    // Teks untuk JavaScript (ikut bahasa yang dipilih)
    const productI18n = @js([
    'sizeUnavailable' => __('site.product.size_unavailable'),
    'stockAvailable' => __('site.product.stock_available', ['count' => ':count']),
    'chooseSize' => __('site.product.choose_size'),
    'addToCart' => __('site.product.add_to_cart'),
    'soldOut' => __('site.product.sold_out'),
    'addFailed' => __('site.product.add_failed'),
]);

    // Clothes punya varian ukuran (harus pilih dulu baru bisa checkout).
    // Accessories gak punya varian, stoknya langsung dari produk itu sendiri,
    // jadi qty & tombol add-to-cart langsung aktif tanpa perlu pilih apa-apa.
    const hasVariants = {{ $product->category === 'clothes' ? 'true' : 'false' }};
    const accessoryStock = {{ $product->category === 'accessories' ? (int) $product->stock : 0 }};

    let selectedSize = null; // size yang sedang aktif dipilih, null kalau belum ada
    let selectedStock = 0; // stok dari size yang aktif, jadi batas atas qty
    let selectedVariantId = null; // id_variant dari size yang aktif, dikirim ke cart

    // Update tampilan visual tombol size (hitam = aktif, putih = tidak aktif)
    function updateSizeButtons() {
        const buttons = document.querySelectorAll('.size-btn');
        buttons.forEach(btn => {
            const size = btn.dataset.size;
            if (size === selectedSize) {
                btn.classList.remove('border-gray-300', 'bg-white', 'text-gray-900');
                btn.classList.add('border-black', 'bg-black', 'text-white');
            } else {
                if (!btn.disabled) {
                    btn.classList.remove('border-black', 'bg-black', 'text-white');
                    btn.classList.add('border-gray-300', 'bg-white', 'text-gray-900');
                }
            }
        });
    }

    // Pilih/batalkan size saat diklik (toggle)
    function toggleSize(size, stock, variantId) {
        if (stock === 0) {
            document.getElementById('size-message').textContent = productI18n.sizeUnavailable;
            return;
        }

        // Klik size yang sudah aktif → batalkan pilihan
        if (selectedSize === size) {
            selectedSize = null;
            selectedStock = 0;
            selectedVariantId = null;
            document.getElementById('size-message').textContent = '';
            updateSizeButtons();
            setQtyEnabled(false);
            return;
        }

        // Klik size baru → pilih size itu
        selectedSize = size;
        selectedStock = stock;
        selectedVariantId = variantId;
        document.getElementById('size-message').textContent = '';
        document.getElementById('stock-message').textContent = productI18n.stockAvailable.replace(':count', stock);
        updateSizeButtons();
        setQtyEnabled(true);
    }

    // ---- Quantity control ----
    const qtyWrapper = document.getElementById('qty-wrapper');
    const qtyInput = document.getElementById('qty-input');
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');
    const addToCartBtn = document.getElementById('addToCartBtn');

    function setQtyEnabled(enabled) {
        qtyInput.disabled = !enabled;
        qtyMinus.disabled = !enabled;
        qtyPlus.disabled = !enabled;
        addToCartBtn.disabled = !enabled;

        qtyWrapper.classList.toggle('opacity-50', !enabled);
        addToCartBtn.textContent = enabled ? productI18n.addToCart : productI18n.chooseSize;

        if (enabled) {
            qtyInput.max = selectedStock;
            qtyInput.value = 1;
        } else {
            qtyInput.max = 1;
            qtyInput.value = 1;
            document.getElementById('stock-message').textContent = '';
        }

        updateQtyButtons();
    }

    function updateQtyButtons() {
        const value = parseInt(qtyInput.value, 10) || 1;
        const max = parseInt(qtyInput.max, 10) || 1;

        qtyMinus.disabled = qtyInput.disabled || value <= 1;
        qtyMinus.classList.toggle('opacity-50', qtyMinus.disabled);

        qtyPlus.disabled = qtyInput.disabled || value >= max;
        qtyPlus.classList.toggle('opacity-50', qtyPlus.disabled);
    }

    qtyMinus.addEventListener('click', () => {
        const value = parseInt(qtyInput.value, 10) || 1;
        if (value > 1) {
            qtyInput.value = value - 1;
        }
        updateQtyButtons();
    });

    qtyPlus.addEventListener('click', () => {
        const value = parseInt(qtyInput.value, 10) || 1;
        const max = parseInt(qtyInput.max, 10) || 1;
        if (value < max) {
            qtyInput.value = value + 1;
        }
        updateQtyButtons();
    });

    qtyInput.addEventListener('input', () => {
        const max = parseInt(qtyInput.max, 10) || 1;
        let value = parseInt(qtyInput.value, 10);

        if (isNaN(value) || value < 1) {
            value = 1;
        } else if (value > max) {
            value = max;
        }

        qtyInput.value = value;
        updateQtyButtons();
    });

    setQtyEnabled(false);

    // Produk accessories langsung siap dibeli (gak ada pilihan ukuran),
    // aktifkan qty & tombol add-to-cart begitu halaman dimuat.
    if (!hasVariants) {
        selectedVariantId = null;
        selectedStock = accessoryStock;
        if (accessoryStock > 0) {
            setQtyEnabled(true);
        } else {
            document.getElementById('size-message').textContent = productI18n.soldOut;
        }
    }

    // ---- Add to Cart ----
    let addToCartBusy = false;

    addToCartBtn.addEventListener('click', () => {
        if (hasVariants && !selectedSize) return;
        if (addToCartBusy) return; // cegah klik ganda = item ditambah dua kali

        addToCartBusy = true;
        addToCartBtn.disabled = true;
        const sizeMessage = document.getElementById('size-message');
        sizeMessage.textContent = '';

        // 'Accept: application/json' WAJIB: tanpa itu, kalau validasi gagal Laravel membalas
        // redirect HTML (bukan JSON), res.json() error, dan pembeli tidak melihat apa-apa.
        fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    product_id: {{ $product->id_product }},
                    variant_id: selectedVariantId,
                    quantity: parseInt(qtyInput.value, 10),
                }),
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.message || productI18n.addFailed);
                }
                return data;
            })
            .then((data) => {
                renderCart(data); // badge & isi drawer langsung terbarui dari response
                openCart();
            })
            .catch((err) => {
                sizeMessage.textContent = err.message;
            })
            .finally(() => {
                addToCartBusy = false;
                addToCartBtn.disabled = qtyInput.disabled;
            });
    });

    // ---- Gallery modal ----
    const galleryImages = @json($product->images->map(fn($image) => Storage::url($image->image_path))->values());

    let currentGalleryIndex = 0;

    function openGallery(index) {
        currentGalleryIndex = index;
        renderGalleryImage();
        document.getElementById('galleryModal').classList.remove('hidden');
        document.getElementById('galleryModal').classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeGallery() {
        document.getElementById('galleryModal').classList.add('hidden');
        document.getElementById('galleryModal').classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function navigateGallery(direction) {
        currentGalleryIndex = (currentGalleryIndex + direction + galleryImages.length) % galleryImages.length;
        renderGalleryImage();
    }

    function renderGalleryImage() {
        if (!galleryImages.length) return;
        document.getElementById('galleryImage').src = galleryImages[currentGalleryIndex];

        const counter = document.getElementById('galleryCounter');
        if (counter) {
            counter.textContent = `${currentGalleryIndex + 1} / ${galleryImages.length}`;
        }
    }

    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('galleryModal');
        if (!modal || modal.classList.contains('hidden')) return;

        if (e.key === 'Escape') closeGallery();
        if (e.key === 'ArrowLeft') navigateGallery(-1);
        if (e.key === 'ArrowRight') navigateGallery(1);
    });
</script>

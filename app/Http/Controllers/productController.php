<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\product;
use App\Models\clothes;
use App\Models\accessoris;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Support\Palette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;

class productController extends Controller
{
    // Daftar produk: cari nama, saring (semua / tersedia / perlu stok / terjadwal / nonaktif),
    // dan ubah stok langsung dari kartu produk tanpa membuka form edit.
    public function produk(Request $request)
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim(mb_substr($q, 0, 100)) : '';
        $filter = $request->query('filter');
        $filter = in_array($filter, ['aktif', 'stok', 'terjadwal', 'nonaktif'], true) ? $filter : 'semua';
        $category = $request->query('kategori');
        $category = in_array($category, ['clothes', 'accessories'], true) ? $category : '';

        $base = product::whereIn('category', ['clothes', 'accessories']);

        $counts = [
            'semua'     => (clone $base)->count(),
            'aktif'     => (clone $base)->where('is_active', true)->where(fn($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))->count(),
            'stok'      => (clone $base)->where('is_active', true)->where(function ($w) {
                $w->where(fn($a) => $a->where('category', 'accessories')->where('stock', '<=', product::LOW_STOCK_THRESHOLD))
                    ->orWhereHas('variants', fn($v) => $v->where('stock', '<=', product::LOW_STOCK_THRESHOLD));
            })->count(),
            'terjadwal' => (clone $base)->where('published_at', '>', now())->count(),
            'nonaktif'  => (clone $base)->where('is_active', false)->count(),
        ];

        $products = (clone $base)
            ->with(['images', 'clothes', 'accessories', 'variants'])
            ->when($q !== '', fn($query) => $query->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->when($category !== '', fn($query) => $query->where('category', $category))
            ->when($filter === 'aktif', fn($query) => $query->where('is_active', true)->where(fn($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now())))
            ->when($filter === 'stok', fn($query) => $query->where('is_active', true)->where(function ($w) {
                $w->where(fn($a) => $a->where('category', 'accessories')->where('stock', '<=', product::LOW_STOCK_THRESHOLD))
                    ->orWhereHas('variants', fn($v) => $v->where('stock', '<=', product::LOW_STOCK_THRESHOLD));
            }))
            ->when($filter === 'terjadwal', fn($query) => $query->where('published_at', '>', now()))
            ->when($filter === 'nonaktif', fn($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(18)
            ->withQueryString();

        return view('dashboard.produk', compact('products', 'counts', 'q', 'filter', 'category'));
    }

    // Form produk baru. ?salin=ID mengisi form dengan data produk lain (tanpa foto), jadi
    // produk yang mirip (beda warna/desain) tidak perlu diketik dari nol.
    public function create(Request $request)
    {
        $source = $request->filled('salin')
            ? product::with(['clothes', 'accessories', 'variants'])->find($request->query('salin'))
            : null;

        return view('dashboard.produk-form', [
            'product' => null,
            'source'  => $source,
        ]);
    }

    public function edit(product $product)
    {
        abort_unless(in_array($product->category, ['clothes', 'accessories'], true), 404);

        $product->load(['images', 'clothes', 'accessories', 'variants']);

        return view('dashboard.produk-form', [
            'product' => $product,
            'source'  => null,
        ]);
    }

    // Ubah stok saja (tanpa membuka form edit). Hanya mengubah angka stok ukuran/produk yang
    // sudah ada: tidak pernah menghapus ukuran, jadi aman dipakai staf harian.
    public function updateStock(Request $request, product $product)
    {
        if ($product->category === 'clothes') {
            $data = $request->validate([
                'sizes'   => 'required|array',
                'sizes.*' => 'nullable|integer|min:0|max:100000',
            ], [
                'sizes.*.integer' => 'Stok harus berupa angka.',
                'sizes.*.min'     => 'Stok tidak boleh kurang dari 0.',
            ]);

            foreach ($product->variants as $variant) {
                $value = $data['sizes'][$variant->label] ?? null;
                if ($value !== null && $value !== '') {
                    $variant->update(['stock' => (int) $value]);
                }
            }
        } else {
            $data = $request->validate([
                'stock' => 'required|integer|min:0|max:100000',
            ], [
                'stock.required' => 'Stok wajib diisi.',
                'stock.integer'  => 'Stok harus berupa angka.',
                'stock.min'      => 'Stok tidak boleh kurang dari 0.',
            ]);

            $product->update(['stock' => (int) $data['stock']]);
        }

        $product->load('variants');
        $product->syncActiveStatus();

        return back()->with('success', 'Stok "' . $product->name . '" sudah diperbarui.');
    }

    /**
     * Rapikan isian form sebelum divalidasi:
     * - sizes[S|M|L|XL] (kolom stok per ukuran, boleh kosong) -> variants. Kolom kosong = ukuran
     *   itu tidak dijual; angka 0 = ukuran dijual tapi habis.
     * - colors[] (palet warna) -> color, satu teks "Nama #hex, Nama #hex".
     * - material_choice (dropdown) + material_other (tulis sendiri) -> material.
     * Request lama yang langsung mengirim variants/color/material tetap diterima apa adanya.
     */
    private function normalizeInput(Request $request): void
    {
        if ($request->has('sizes')) {
            $variants = [];
            foreach (['S', 'M', 'L', 'XL'] as $size) {
                $stock = $request->input("sizes.$size");
                if ($stock !== null && $stock !== '') {
                    $variants[] = ['size' => $size, 'stock' => $stock];
                }
            }
            $request->merge(['variants' => $variants]);
        }

        if ($request->has('colors')) {
            $colors = $request->input('colors');
            $request->merge(['color' => is_array($colors) ? Palette::serialize($colors) : '']);
        }

        if ($request->filled('material_choice')) {
            $choice = (string) $request->input('material_choice');
            $request->merge([
                'material' => $choice === Palette::OTHER
                    ? trim((string) $request->input('material_other'))
                    : $choice,
            ]);
        }
    }

    public function store(Request $request)
    {
        $this->normalizeInput($request);

        $validated = $request->validate([
            'category'              => 'required|in:clothes,accessories',

            'name'                  => 'required|string|max:255',
            'price'                 => 'required|integer|min:0',
            'weight'                => 'required|integer|min:1',
            'description'           => 'nullable|string',

            'release_mode'          => 'required|in:now,scheduled',
            'published_at'          => [
                'required_if:release_mode,scheduled',
                'nullable',
                'date',
                'after:now',
                'before_or_equal:' . now()->addDays(7)->endOfDay(),
            ],

            // Kolom milik kategori lain (mis. stok aksesoris yang tersembunyi di form pakaian) ikut
            // terkirim kosong dari browser. exclude_unless membuang kolom itu sebelum divalidasi.
            // Clothes
            // Warna dipakai langsung di atribut style judul produk, jadi huruf/angka/spasi/#(),.% saja
            'color'                 => ['exclude_unless:category,clothes', 'required_if:category,clothes', 'string', 'max:200', 'regex:/^[\p{L}\p{N}\s#(),.%\/-]+$/u'],
            'material'              => 'exclude_unless:category,clothes|required_if:category,clothes|string|max:100',
            'variants'              => 'exclude_unless:category,clothes|required_if:category,clothes|array|min:1',
            'variants.*.size'       => 'exclude_unless:category,clothes|required_if:category,clothes|in:S,M,L,XL|distinct',
            'variants.*.stock'      => 'exclude_unless:category,clothes|required_if:category,clothes|integer|min:0',

            // Accessories
            'accessory_type'        => 'exclude_unless:category,accessories|required_if:category,accessories|in:keychain,sticker,totebag',
            'stock'                 => 'exclude_unless:category,accessories|required_if:category,accessories|integer|min:0',

            'images'                => 'nullable|array|max:8',
            'images.*'              => 'image|max:5120',
        ], [
            'category.required'     => 'Kategori wajib dipilih.',
            'category.in'           => 'Kategori tidak valid.',

            'name.required'         => 'Nama produk wajib diisi.',
            'name.max'              => 'Nama produk maksimal 255 karakter.',

            'price.required'        => 'Harga wajib diisi.',
            'price.integer'         => 'Harga harus berupa angka.',
            'price.min'             => 'Harga tidak boleh kurang dari 0.',

            'weight.required'       => 'Berat produk wajib diisi.',
            'weight.integer'        => 'Berat harus berupa angka.',
            'weight.min'            => 'Berat minimal 1 gram.',

            'color.required_if'     => 'Pilih minimal satu warna.',
            'color.regex'           => 'Warna hanya boleh huruf, angka, dan karakter # ( ) , . % -',
            'images.max'            => 'Maksimal 8 foto per produk.',
            'variants.*.size.distinct' => 'Ukuran tidak boleh dobel.',
            'color.max'             => 'Daftar warna terlalu panjang, kurangi jumlah warnanya.',

            'material.required_if'  => 'Bahan wajib dipilih atau diisi.',
            'material.max'          => 'Material maksimal 100 karakter.',

            'release_mode.required'        => 'Pilih mau publish sekarang atau dijadwalkan.',
            'release_mode.in'              => 'Pilihan rilis tidak valid.',
            'published_at.required_if'     => 'Tanggal & jam rilis wajib diisi kalau memilih jadwalkan.',
            'published_at.date'            => 'Format tanggal & jam tidak valid.',
            'published_at.after'           => 'Waktu rilis harus di masa depan.',
            'published_at.before_or_equal' => 'Waktu rilis maksimal 7 hari dari sekarang.',

            'variants.required_if'         => 'Isi stok minimal satu ukuran (ukuran yang tidak dijual boleh dikosongkan).',
            'variants.array'               => 'Format ukuran & stok tidak valid.',
            'variants.min'                 => 'Isi stok minimal satu ukuran (ukuran yang tidak dijual boleh dikosongkan).',
            'variants.*.size.required_if'  => 'Ukuran wajib dipilih.',
            'variants.*.size.in'           => 'Ukuran harus salah satu dari S, M, L, atau XL.',
            'variants.*.stock.required_if' => 'Stok wajib diisi.',
            'variants.*.stock.integer'     => 'Stok harus berupa angka.',
            'variants.*.stock.min'         => 'Stok tidak boleh kurang dari 0.',

            'accessory_type.required_if'   => 'Tipe aksesoris wajib dipilih.',
            'accessory_type.in'            => 'Tipe aksesoris harus salah satu dari Keychain, Sticker, atau Totebag.',
            'stock.required_if'            => 'Stok wajib diisi.',
            'stock.integer'                => 'Stok harus berupa angka.',
            'stock.min'                    => 'Stok tidak boleh kurang dari 0.',

            'images.array'           => 'Format foto tidak valid.',
            'images.*.image'         => 'File yang diupload harus berupa gambar.',
            'images.*.max'           => 'Ukuran tiap foto maksimal 5MB.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // 1. Simpan data dasar produk ke tabel products
            $product = product::create([
                'category'     => $validated['category'],
                'name'         => $validated['name'],
                'slug'         => Str::slug($validated['name']) . '-' . uniqid(),
                'price'        => $validated['price'],
                'weight'       => $validated['weight'],
                'description'  => $validated['description'] ?? null,
                'is_active'    => true,
                // Accessories pakai stok tunggal, clothes tetap null (dihitung dari variants)
                'stock'        => $validated['category'] === 'accessories' ? $validated['stock'] : null,
                'published_at' => $validated['release_mode'] === 'scheduled'
                    ? $validated['published_at']
                    : now(),
            ]);

            // 2. Simpan detail sesuai kategori
            if ($validated['category'] === 'clothes') {
                clothes::create([
                    'product_id' => $product->id_product,
                    'color'      => $validated['color'],
                    'material'   => $validated['material'],
                ]);

                foreach ($validated['variants'] as $variant) {
                    ProductVariant::create([
                        'product_id' => $product->id_product,
                        'label'      => $variant['size'],
                        'stock'      => $variant['stock'],
                    ]);
                }
            } else {
                accessoris::create([
                    'product_id' => $product->id_product,
                    'type'       => $validated['accessory_type'],
                ]);
            }

            // 3. Konversi & simpan tiap foto yang diupload sebagai WebP
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $filename = Str::uuid() . '.webp';
                    $folder   = 'products/' . $validated['category'];
                    Storage::disk('public')->makeDirectory($folder);
                    // Sisi terpanjang dibatasi 1600px: foto kamera/HP (3000-4000px) tanpa dikecilkan bikin
                    // halaman produk berat. scaleDown() tidak pernah membesarkan foto yang sudah kecil.
                    $encoded = Image::decode($file)->scaleDown(width: 1600, height: 1600)->encode(new WebpEncoder(quality: 80));
                    Storage::disk('public')->put("{$folder}/{$filename}", (string) $encoded);
                    ProductImage::create([
                        'product_id' => $product->id_product,
                        'image_path' => "{$folder}/{$filename}",
                        'sort_order' => $index,
                    ]);
                }
            }

            // 4. Hitung ulang status aktif/sold-out berdasarkan stok yang baru diinput
            $product->load('variants');
            $product->syncActiveStatus();
        });

        return redirect()
            ->route('dashboard.produk')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function destroy(Product $product)
    {
        $imagePaths = $product->images->pluck('image_path');
        DB::transaction(function () use ($product) {
            CartItem::where('product_id', $product->id_product)->delete();
            $product->delete();
        });
        // Baru hapus file fisik setelah transaksi database beneran sukses
        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('dashboard.produk')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function update(Request $request, Product $product)
    {
        // Kategori gak bisa diganti lewat form edit — select-nya di-disable di
        // view, tapi tetep dikirim via hidden input (lihat field/category-select).
        // Kita paksa balik ke kategori asli produk buat jaga-jaga kalau hidden
        // input somehow gak kekirim/dimanipulasi.
        $category = $product->category;
        $request->merge(['category' => $category]);
        $this->normalizeInput($request);

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'price'                 => 'required|integer|min:0',
            'weight'                => 'required|integer|min:1',
            'description'           => 'nullable|string',

            'release_mode'          => 'required|in:now,scheduled',
            'published_at'          => [
                'required_if:release_mode,scheduled',
                'nullable',
                'date',
                'before_or_equal:' . now()->addDays(7)->endOfDay(),
            ],

            // Kolom milik kategori lain (mis. stok aksesoris yang tersembunyi di form pakaian) ikut
            // terkirim kosong dari browser. exclude_unless membuang kolom itu sebelum divalidasi.
            // Clothes
            // Warna dipakai langsung di atribut style judul produk, jadi huruf/angka/spasi/#(),.% saja
            'color'                 => ['exclude_unless:category,clothes', 'required_if:category,clothes', 'string', 'max:200', 'regex:/^[\p{L}\p{N}\s#(),.%\/-]+$/u'],
            'material'              => 'exclude_unless:category,clothes|required_if:category,clothes|string|max:100',
            'variants'              => 'exclude_unless:category,clothes|required_if:category,clothes|array|min:1',
            'variants.*.size'       => 'exclude_unless:category,clothes|required_if:category,clothes|in:S,M,L,XL|distinct',
            'variants.*.stock'      => 'exclude_unless:category,clothes|required_if:category,clothes|integer|min:0',

            // Accessories
            'accessory_type'        => 'exclude_unless:category,accessories|required_if:category,accessories|in:keychain,sticker,totebag',
            'stock'                 => 'exclude_unless:category,accessories|required_if:category,accessories|integer|min:0',

            'images'                => 'nullable|array|max:8',
            'images.*'              => 'image|max:5120',

            'delete_images'         => 'nullable|array',
            'delete_images.*'       => 'integer|exists:product_images,id_product_image',
        ], [
            'name.required'         => 'Nama produk wajib diisi.',
            'price.required'        => 'Harga wajib diisi.',
            'price.integer'         => 'Harga harus berupa angka.',
            'weight.required'       => 'Berat produk wajib diisi.',
            'weight.integer'        => 'Berat harus berupa angka.',
            'weight.min'            => 'Berat minimal 1 gram.',

            'color.required_if'     => 'Pilih minimal satu warna.',
            'color.regex'           => 'Warna hanya boleh huruf, angka, dan karakter # ( ) , . % -',
            'images.max'            => 'Maksimal 8 foto per produk.',
            'variants.*.size.distinct' => 'Ukuran tidak boleh dobel.',
            'material.required_if'  => 'Bahan wajib dipilih atau diisi.',

            'release_mode.required'        => 'Pilih mau publish sekarang atau dijadwalkan.',
            'published_at.required_if'     => 'Tanggal & jam rilis wajib diisi kalau memilih jadwalkan.',
            'published_at.date'            => 'Format tanggal & jam tidak valid.',
            'published_at.before_or_equal' => 'Waktu rilis maksimal 7 hari dari sekarang.',

            'variants.required_if'         => 'Isi stok minimal satu ukuran (ukuran yang tidak dijual boleh dikosongkan).',
            'variants.*.size.required_if'  => 'Ukuran wajib dipilih.',
            'variants.*.size.in'           => 'Ukuran harus salah satu dari S, M, L, atau XL.',
            'variants.*.stock.required_if' => 'Stok wajib diisi.',

            'accessory_type.required_if'   => 'Tipe aksesoris wajib dipilih.',
            'stock.required_if'            => 'Stok wajib diisi.',

            'images.*.image'        => 'File yang diupload harus berupa gambar.',
            'images.*.max'          => 'Ukuran tiap foto maksimal 5MB.',
        ]);

        DB::transaction(function () use ($validated, $request, $product, $category) {
            // 1. Update data dasar produk
            $product->update([
                'name'         => $validated['name'],
                'price'        => $validated['price'],
                'weight'       => $validated['weight'],
                'description'  => $validated['description'] ?? null,
                'stock'        => $category === 'accessories' ? $validated['stock'] : $product->stock,
                // Produk yang sudah tayang tetap memakai tanggal rilis aslinya. Dulu tiap edit
                // (ganti harga/foto) menimpa tanggal rilis jadi "sekarang".
                'published_at' => $validated['release_mode'] === 'scheduled'
                    ? $validated['published_at']
                    : ($product->published_at && $product->published_at->isPast() ? $product->published_at : now()),
            ]);

            // 2. Update detail sesuai kategori
            if ($category === 'clothes') {
                $product->clothes->update([
                    'color'    => $validated['color'],
                    'material' => $validated['material'],
                ]);

                // Varian di-update di tempatnya (berdasarkan ukuran), TIDAK dihapus lalu dibuat ulang.
                // Dulu semua varian dihapus: ID-nya berganti, keranjang pembeli ikut kosong, dan
                // pesanan pending yang kedaluwarsa tidak bisa lagi mengembalikan stok ke varian itu.
                $submitted = collect($validated['variants'])->keyBy('size');

                $removedIds = $product->variants()->whereNotIn('label', $submitted->keys())->pluck('id_variant');
                if ($removedIds->isNotEmpty()) {
                    CartItem::whereIn('variant_id', $removedIds)->delete();
                    ProductVariant::whereIn('id_variant', $removedIds)->delete();
                }

                foreach ($submitted as $size => $variant) {
                    ProductVariant::updateOrCreate(
                        ['product_id' => $product->id_product, 'label' => $size],
                        ['stock' => $variant['stock']],
                    );
                }
            } else {
                $product->accessories->update([
                    'type' => $validated['accessory_type'],
                ]);
            }

            // 3. Hapus foto yang ditandai untuk dihapus
            if (!empty($validated['delete_images'])) {
                $imagesToDelete = ProductImage::whereIn('id_product_image', $validated['delete_images'])
                    ->where('product_id', $product->id_product)
                    ->get();
                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }

            // 4. Kalau ada foto baru diupload, tambahkan
            if ($request->hasFile('images')) {
                $startOrder = ($product->images()->max('sort_order') ?? -1) + 1;
                foreach ($request->file('images') as $index => $file) {
                    $filename = Str::uuid() . '.webp';
                    $folder   = 'products/' . $category;
                    Storage::disk('public')->makeDirectory($folder);
                    // Sisi terpanjang dibatasi 1600px: foto kamera/HP (3000-4000px) tanpa dikecilkan bikin
                    // halaman produk berat. scaleDown() tidak pernah membesarkan foto yang sudah kecil.
                    $encoded = Image::decode($file)->scaleDown(width: 1600, height: 1600)->encode(new WebpEncoder(quality: 80));
                    Storage::disk('public')->put("{$folder}/{$filename}", (string) $encoded);
                    ProductImage::create([
                        'product_id' => $product->id_product,
                        'image_path' => "{$folder}/{$filename}",
                        'sort_order' => $startOrder + $index,
                    ]);
                }
            }

            // 5. Hitung ulang status berdasarkan stok terbaru
            $product->load('variants');
            $product->syncActiveStatus();
        });

        return redirect()
            ->route('dashboard.produk')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function show(string $slug)
    {
        $product = product::where('slug', $slug)
            ->with(['images', 'clothes', 'accessories', 'variants'])
            ->firstOrFail();

        // Produk yang masih dijadwalkan (belum waktunya tayang) gak boleh
        // diakses langsung lewat URL walau slug-nya udah ketebak
        if ($product->is_scheduled) {
            abort(404);
        }

        return view('store.product', compact('product'));
    }
}
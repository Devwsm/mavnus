<?php

namespace App\Http\Controllers;

use App\Models\product;

class homeController extends Controller
{
    //
    public function home()
    {
        $clothesProducts = product::clothesCategory()
            ->active()               // hanya produk yang stoknya masih ada (bukan Sold Out)
            ->with(['images', 'clothes', 'variants']) // sekalian ambil foto & detail warna/material/stok, hindari N+1 query
            ->latest()                // urutkan dari produk terbaru ditambahkan
            ->take(4)                 // batasi cuma 4 produk (sesuai slot grid di landing page)
            ->get();                  // eksekusi query, hasilnya disimpan ke variable

        $accessoriesProducts = product::accessoriesCategory()
            ->active()
            ->with('images')
            ->latest()
            ->take(4)
            ->get();

        // Jumlah desain per kategori (tampil sebagai angka yang naik di kartu kategori)
        $clothesCount = product::clothesCategory()->active()->count();
        $accessoriesCount = product::accessoriesCategory()->active()->count();

        return view('pages.home', compact('clothesProducts', 'accessoriesProducts', 'clothesCount', 'accessoriesCount'));
    }

    public function clothes()
    {
        $products = product::clothesCategory()
            ->active()
            ->with(['images', 'clothes', 'variants'])
            ->when($this->priceParam('price_min'), fn($query, $min) => $query->where('price', '>=', $min))
            ->when($this->priceParam('price_max'), fn($query, $max) => $query->where('price', '<=', $max))
            ->latest()
            ->paginate(12)
            ->withQueryString();
        return view('pages.clothes', compact('products'));
    }

    public function accessoris()
    {
        $products = product::accessoriesCategory()
            ->active()
            ->with('images')
            ->when($this->priceParam('price_min'), fn($query, $min) => $query->where('price', '>=', $min))
            ->when($this->priceParam('price_max'), fn($query, $max) => $query->where('price', '<=', $max))
            ->latest()
            ->paginate(12)
            ->withQueryString();
        return view('pages.accessoris', compact('products'));
    }

    public function footerInfo()
    {
        return view('pages.footer-info');
    }

    // ?price_min[]=1 (array) atau ?price_min=abc bikin query error 500 — cuma terima angka biasa
    private function priceParam(string $key): ?int
    {
        $value = request()->query($key);

        return is_string($value) && ctype_digit($value) && strlen($value) <= 12 ? (int) $value : null;
    }
}
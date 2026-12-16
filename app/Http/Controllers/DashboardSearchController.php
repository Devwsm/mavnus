<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\product;
use App\Models\User;
use App\Support\Like;
use Illuminate\Http\Request;

// Pencarian di bar atas dashboard: satu kata kunci dicari di pesanan, produk, dan anggota sekaligus.
class DashboardSearchController extends Controller
{
    private const PER_GROUP = 5;

    public function index(Request $request)
    {
        // ?q[]=x (array) bikin error, jadi cuma terima string
        $q = $request->query('q');
        $q = is_string($q) ? trim(mb_substr($q, 0, 100)) : '';

        if ($q === '') {
            return view('dashboard.search', ['q' => '', 'orders' => collect(), 'products' => collect(), 'members' => collect(), 'counts' => ['orders' => 0, 'products' => 0, 'members' => 0]]);
        }

        $orderQuery = Order::filter(['q' => $q]);
        $productQuery = product::whereIn('category', ['clothes', 'accessories'])
            ->whereRaw(Like::sql('name'), [Like::contains($q)]);
        $memberQuery = User::search($q);

        $counts = [
            'orders'   => (clone $orderQuery)->count(),
            'products' => (clone $productQuery)->count(),
            'members'  => (clone $memberQuery)->count(),
        ];

        $orders = $orderQuery->with('items')->latest()->limit(self::PER_GROUP)->get();
        $products = $productQuery->with(['images', 'variants'])->latest()->limit(self::PER_GROUP)->get();
        $members = $memberQuery->withCount('orders')->latest()->orderByDesc('id')->limit(self::PER_GROUP)->get();

        return view('dashboard.search', compact('q', 'orders', 'products', 'members', 'counts'));
    }
}
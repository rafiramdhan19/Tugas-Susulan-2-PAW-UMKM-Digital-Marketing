<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerId = auth()->id();
        $valid    = ['paid', 'shipped', 'completed'];   // transaksi yang dihitung sebagai penjualan

        $sales = Order::where('seller_id', $sellerId)->whereIn('status', $valid);

        $stats = [
            'revenue'  => (clone $sales)->sum('subtotal'),
            'orders'   => (clone $sales)->count(),
            'pending'  => Order::where('seller_id', $sellerId)->whereIn('status', ['pending', 'paid'])->count(),
            'products' => auth()->user()->products()->count(),
        ];

        $topProducts = OrderItem::select('product_name', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('order', fn ($q) => $q->where('seller_id', $sellerId)->whereIn('status', $valid))
            ->groupBy('product_name')->orderByDesc('total_qty')->limit(5)->get();

        // Agregasi per bulan dilakukan di PHP agar kompatibel di MySQL/SQLite/PostgreSQL
        $monthly = (clone $sales)->where('created_at', '>=', now()->subMonths(5)->startOfMonth())->get(['subtotal', 'created_at'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))
            ->map(fn ($g) => ['orders' => $g->count(), 'revenue' => $g->sum('subtotal')])
            ->sortKeys();

        $lowStock = auth()->user()->products()->where('stock', '<=', 5)->orderBy('stock')->limit(5)->get();

        return view('seller.dashboard', compact('stats', 'topProducts', 'monthly', 'lowStock'));
    }
}

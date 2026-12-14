<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $valid = ['paid', 'shipped', 'completed'];

        return view('admin.dashboard', [
            'stats' => [
                'sellers'  => User::where('role', 'seller')->count(),
                'buyers'   => User::where('role', 'buyer')->count(),
                'products' => Product::count(),
                'orders'   => Order::whereIn('status', $valid)->count(),
                'gmv'      => Order::whereIn('status', $valid)->sum('total'),
            ],
            'latestOrders' => Order::with(['buyer', 'seller'])->latest()->limit(8)->get(),
        ]);
    }
}

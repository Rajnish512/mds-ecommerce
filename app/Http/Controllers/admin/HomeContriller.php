<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class HomeContriller extends Controller
{
    public function index()
    {
        $stats = [
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
            'products' => Product::count(),
            'low_stock' => Product::where('status', true)->where('stock', '<=', 5)->count(),
            'customers' => Order::distinct('phone')->count('phone'),
        ];

        $recentOrders = Order::latest()->take(8)->get();
        $lowStock = Product::where('status', true)->where('stock', '<=', 5)->orderBy('stock')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}

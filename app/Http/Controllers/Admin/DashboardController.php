<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User};

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $revenue = Order::where('status', 'Lunas')->sum('total');
        $customers = User::where('role', 'user')->count();
        $lowStock = Product::where('stok', '<=', 5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'revenue', 'customers', 'lowStock'));
    }
}
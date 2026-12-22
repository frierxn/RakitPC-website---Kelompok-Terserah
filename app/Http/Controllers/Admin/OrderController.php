<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        // Pastikan ada 'items.product.reviews'
        $orders = Order::with(['user', 'items.product.reviews'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function markPaid(Order $order)
    {
        $order->update(['status' => 'Lunas']);
        return back()->with('success', 'Status diperbarui');
    }
}
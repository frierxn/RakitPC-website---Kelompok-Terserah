<?php

namespace App\Http\Controllers;

use App\Models\{Order, Product, Review};
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- Tambahan untuk authorize()

class HistoryController extends Controller
{
    use AuthorizesRequests; // <-- Tambahan untuk authorize()

    public function index()
    {
        // --- TAMBAHAN: AUTO-REPAIR UNTUK ULASAN YANG order_id-NYA NULL ---
        $brokenReviews = auth()->user()->reviews()->whereNull('order_id')->get();
        foreach ($brokenReviews as $br) {
            // Cari pesanan lunas terakhir user untuk produk ini
            $order = \App\Models\Order::where('user_id', auth()->id())
                        ->where('status', 'Lunas')
                        ->whereHas('items', fn($q) => $q->where('product_id', $br->product_id))
                        ->latest()
                        ->first();
            if ($order) {
                $br->update(['order_id' => $order->id]);
            }
        }
        // ------------------------------------------------------------------

        $orders = auth()->user()->orders()->with('items.product')->latest()->get();
        $reviews = auth()->user()->reviews()->get(); 
        
        return view('history.index', compact('orders', 'reviews'));
    }

    public function pay(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        if ($order->status !== 'Lunas') {
            $order->update(['status' => 'Lunas']);
        }
        return back()->with('success', 'Pembayaran berhasil.');
    }

        // Parameter pertama sekarang menerima $order
    public function reviewStore(Request $r, \App\Models\Order $order, Product $product)
    {
        // 1. Cek keamanan (pastikan order ini milik user dan lunas)
        if ($order->user_id !== auth()->id() || $order->status !== 'Lunas') {
            abort(403, 'Akses ditolak.');
        }

        // 2. Validasi input
        $data = $r->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'teks' => ['required', 'string', 'max:1000'],
        ]);

        // 3. Simpan (order_id sekarang didapat langsung dari URL)
        \App\Models\Review::updateOrCreate(
            [
                'user_id' => auth()->id(), 
                'product_id' => $product->id,
                'order_id' => $order->id 
            ],
            [
                'rating' => $data['rating'], 
                'teks' => $data['teks'], 
                'tgl' => now()->toDateString()
            ]
        );

        return back()->with('success', 'Ulasan berhasil disimpan.');
    }

    public function reviewDestroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return back()->with('success', 'Ulasan dihapus.');
    }
}
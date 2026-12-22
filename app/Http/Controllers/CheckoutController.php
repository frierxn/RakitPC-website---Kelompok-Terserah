<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $items = $user->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }
        if ($user->addresses()->count() === 0) {
            return redirect()->route('profile.edit')->with('error', 'Tambahkan alamat dulu.');
        }

        $addresses = $user->addresses()->orderByDesc('utama')->get();
        $total = $items->sum(fn($i) => $i->product->harga * $i->qty);
        $count = $items->sum('qty');

        return view('checkout.index', compact('items', 'addresses', 'total', 'count'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'address_id' => ['required', 'exists:addresses,id'],
            'metode' => ['required', 'string'],
            'mode' => ['required', 'in:bayar,nanti'],
        ]);

        $user = auth()->user();
        $items = $user->cartItems()->with('product')->get();

        foreach ($items as $it) {
            if ($it->product->stok < $it->qty) {
                return back()->with('error', "Stok {$it->product->nama} tidak cukup.");
            }
        }

        $address = $user->addresses()->findOrFail($data['address_id']);

        DB::transaction(function () use ($user, $items, $address, $data) {
            $order = Order::create([
                'kode' => Order::nextKode(),
                'user_id' => $user->id,
                'tgl' => now()->toDateString(),
                'metode' => $data['metode'],
                'alamat' => "{$address->label} – {$address->teks}",
                'total' => $items->sum(fn($i) => $i->product->harga * $i->qty),
                'status' => $data['mode'] === 'bayar' ? 'Lunas' : 'Menunggu Pembayaran',
            ]);

            foreach ($items as $it) {
                $order->items()->create([
                    'product_id' => $it->product_id,
                    'nama' => $it->product->nama,
                    'harga' => $it->product->harga,
                    'qty' => $it->qty,
                ]);
                $it->product->decrement('stok', $it->qty);
            }

            $user->cartItems()->delete();
        });

        return redirect()->route('history.index')->with('success', 'Pesanan berhasil dibuat.');
    }
}
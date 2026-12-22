<?php

namespace App\Http\Controllers;

use App\Models\{CartItem, Product};
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('product')->get();
        $subtotal = $items->sum(fn($i) => $i->product->harga * $i->qty);
        return view('cart.index', compact('items', 'subtotal'));
    }

    public function store(Request $r)
    {
        $p = Product::findOrFail($r->input('product_id'));
        $row = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $p->id,
        ]);

        $nextQty = ($row->qty ?? 0) + 1;
        if ($nextQty > $p->stok) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $row->qty = $nextQty;
        $row->save();

        return back()->with('success', 'Ditambahkan ke keranjang');
    }

    public function update(Request $r, CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $newQty = $item->qty + (int) $r->input('delta', 0);

        if ($newQty > $item->product->stok) {
            return back()->with('error', 'Stok tidak mencukupi');
        }
        if ($newQty < 1) {
            $item->delete();
            return back();
        }

        $item->update(['qty' => $newQty]);
        return back();
    }

    public function destroy(CartItem $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $item->delete();
        return back();
    }

    public function clear()
    {
        auth()->user()->cartItems()->delete();
        return redirect()->route('katalog')->with('success', 'Keranjang dikosongkan.');
    }
}
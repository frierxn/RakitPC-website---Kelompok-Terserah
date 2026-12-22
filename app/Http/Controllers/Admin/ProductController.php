<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\{Category, Product};
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $r)
    {
        $data = $r->validated();

        if ($r->hasFile('img')) {
            $data['img'] = $r->file('img')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.produk.index')->with('success', 'Produk disimpan');
    }

    public function edit(Product $produk)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('produk', 'categories'));
    }

    public function update(ProductRequest $r, Product $produk)
    {
        $data = $r->validated();

        if ($r->hasFile('img')) {
            if ($produk->img) Storage::disk('public')->delete($produk->img);
            $data['img'] = $r->file('img')->store('products', 'public');
        }

        $produk->update($data);
        return redirect()->route('admin.produk.index')->with('success', 'Produk diperbarui');
    }

    public function destroy(Product $produk)
    {
        // 1. Hapus gambar dari storage (jika ada)
        if ($produk->img) {
            Storage::disk('public')->delete($produk->img);
        }
        
        // 2. Hapus data keranjang yang berisi produk ini (agar tidak error)
        \App\Models\CartItem::where('product_id', $produk->id)->delete();
        
        // 3. Hapus produk
        $produk->delete();
        
        return back()->with('success', 'Produk berhasil dihapus');
    }
}
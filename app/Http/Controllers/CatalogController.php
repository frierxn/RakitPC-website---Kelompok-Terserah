<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $r)
    {
        $q = (string) $r->input('q', '');
        $cat = (string) $r->input('c', '');
        $st = (string) $r->input('st', '');
        $min = (int) $r->input('min', 0);
        $max = (int) $r->input('max', 0);

        $products = Product::with('category')
            ->when($q, fn($x) => $x->where('nama', 'like', "%$q%"))
            ->when($cat, fn($x) => $x->whereHas('category', fn($c) => $c->where('nama', $cat)))
            
            ->when($st === 'in', fn($x) => $x->where('stok', '>', 0))
            ->when($st === 'out', fn($x) => $x->where('stok', '<=', 0))
            ->when($min, fn($x) => $x->where('harga', '>=', $min))
            ->when($max, fn($x) => $x->where('harga', '<=', $max))
            ->get();

        $categories = Category::all();
        $totalIn = Product::where('stok', '>', 0)->count();
        $totalOut = Product::where('stok', 0)->count();

        return view('catalog.index', compact('products', 'categories', 'q', 'cat', 'st', 'min', 'max', 'totalIn', 'totalOut'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'reviews.user']);
        return view('catalog.show', compact('product'));
    }
}
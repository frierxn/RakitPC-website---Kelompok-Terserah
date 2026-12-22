<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product};

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->take(8)->get();
        $categories = Category::all();
        return view('home', compact('products', 'categories'));
    }
}
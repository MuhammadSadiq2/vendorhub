<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::active()
            ->orderBy('name')
            ->orderBy('id')
            ->limit(6)
            ->get(['id', 'name', 'image']);

        $products = Product::available()
            ->where('stock', '>', 0)
            ->latest()
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'name', 'price', 'image']);

        return view('welcome', compact('categories', 'products'));
    }
}

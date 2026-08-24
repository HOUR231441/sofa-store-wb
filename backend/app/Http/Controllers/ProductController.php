<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home()
    {
        $featured = Product::query()->latest()->take(6)->get();
        return view('home', compact('featured'));
    }

    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->category, fn ($q) => $q->where('category', $request->category))
            ->when($request->designer, fn ($q) => $q->where('designer', $request->designer))
            ->when($request->certification, fn ($q) => $q->where('certification', $request->certification))
            ->latest()
            ->get();

        $designers = Product::query()->select('designer')->distinct()->pluck('designer');
        $certifications = Product::query()->select('certification')->distinct()->pluck('certification');

        return view('products.index', compact('products', 'designers', 'certifications'));
    }

    public function show(Product $product)
    {
        $related = Product::where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}

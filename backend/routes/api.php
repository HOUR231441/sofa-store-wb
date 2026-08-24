<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'service' => 'sofa-store-api',
]));

Route::get('/products', function () {
    return Product::query()->latest()->paginate(12);
});

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'designer', 'certification',
        'description', 'price', 'stock', 'image', 'material', 'dimensions'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function inStock(): bool
    {
        return $this->stock > 0;
    }
}

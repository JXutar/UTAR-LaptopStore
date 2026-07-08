<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'brand', 'model', 'name', 'description',
        'price', 'stock', 'image_path', 'cpu', 'gpu', 'ram_gb',
        'storage', 'screen_size', 'os', 'extra_specs',
    ];

    protected $casts = [
        'extra_specs' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}

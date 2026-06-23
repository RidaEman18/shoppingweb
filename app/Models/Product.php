<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'stock',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating') ?? 5.0, 1);
    }

    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    
    public function scopeOnSale($query)
    {
        return $query->whereNotNull('sale_price')->where('sale_price', '<', 'price');
    }

    
    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'compare_price',
        'stock',
        'sku',
        'image',
        'badge',
        'color',
        'size',
        'material',
        'weight',
        'warranty',
        'avg_rating',
        'reviews_count',
        'sales_count',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'avg_rating' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    /**
     * Product ka vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Product ki category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product ke reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Product ke order items
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Product wishlist mein
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Product carts mein
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Active products only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Featured products only
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * In stock products
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
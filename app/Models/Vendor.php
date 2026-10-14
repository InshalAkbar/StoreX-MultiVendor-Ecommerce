<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'avatar',
        'category',
        'tagline',
        'description',
        'about_title',
        'about_body',
        'about_body_2',
        'image',
        'email',
        'phone',
        'location',
        'specialty',
        'response_time',
        'shipping_info',
        'products_count',
        'avg_rating',
        'reviews_count',
        'since',
        'total_revenue',
        'is_verified',
        'is_active',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'avg_rating' => 'decimal:2',
        'total_revenue' => 'decimal:2',
    ];

    /**
     * Vendor ka user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vendor ke products
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Vendor ke order items
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Vendor ke reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Active vendors only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Verified vendors only
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
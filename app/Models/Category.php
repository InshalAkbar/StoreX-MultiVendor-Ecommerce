<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'mini_label',
        'products_count',
        'vendors_count',
        'avg_rating',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'avg_rating' => 'decimal:2',
    ];

    /**
     * Category ke products
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Active categories only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'vendor_id',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    /**
     * Review ka user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Review ka product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Review ka vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Approved reviews only
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
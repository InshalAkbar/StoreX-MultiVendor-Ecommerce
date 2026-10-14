<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'quantity',
    ];

    /**
     * Cart ka user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cart ka product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Cart ka subtotal
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->product->price;
    }
}
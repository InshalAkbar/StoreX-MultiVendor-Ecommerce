<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'vendor_id',
        'product_name',
        'product_image',
        'price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Order item ka order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Order item ka product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Order item ka vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
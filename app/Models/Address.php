<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'name',
        'phone',
        'address',
        'city',
        'state',
        'zip',
        'country',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Address ka user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Default address
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }
}
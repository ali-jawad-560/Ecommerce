<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'image',
        'user_name',
    ];

    // Seller who owns this product
    public function user()
    {
        return $this->belongsTo(User::class, 'user_name');
    }

    // Users who have this product in their cart
    public function users()
    {
        return $this->belongsToMany(User::class, 'cart_items', 'product_id', 'user_id')
            ->withPivot(['userType', 'quantity'])
            ->withTimestamps();
    }
}
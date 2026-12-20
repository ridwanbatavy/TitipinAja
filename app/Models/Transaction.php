<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
    'product_id',
    'buyer_id',
    'seller_id',
    'agreed_price',
    'payment_method',
    'payment_proof',
    'status',
    'notes',
];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function review()
    {
    return $this->hasOne(Review::class);
    }
}
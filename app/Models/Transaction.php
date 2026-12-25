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
        'admin_fee',
        'payment_method',
        'payment_proof',
        'status',
        'notes',
    ];

    public static function calculateAdminFee(float|int $price): int
    {
        if ($price < 50000) {
            return 2000;
        } elseif ($price < 200000) {
            return 5000;
        } elseif ($price < 500000) {
            return 10000;
        }

        $fee = (int) (round(($price * 0.03) / 1000) * 1000);
        return max(15000, $fee);
    }

    public function getTotalPayableAttribute(): int
    {
        return (int) $this->agreed_price + (int) $this->admin_fee;
    }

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
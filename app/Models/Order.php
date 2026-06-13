<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['pembeli_id', 'product_id', 'total_bayar', 'status_pembayaran'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }
}
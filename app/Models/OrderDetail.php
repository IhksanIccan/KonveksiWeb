<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'design_file',
        'notes',
        'subtotal',
    ];

    // Relasi balik ke Order utama
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Produk yang dipesan
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

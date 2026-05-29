<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'order_id',
        'bank_name',
        'amount',
        'proof_of_payment',
        'status',
    ];

    /**
     * Relasi ke model Order.
     * Fungsi ini wajib ada agar admin bisa memanggil data:
     * $payment->order->order_code (untuk melihat kode pesanan)
     * $payment->order->customer_name (untuk melihat nama pelanggan)
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
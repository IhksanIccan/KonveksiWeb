<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment Protection).
     * Semua kolom yang didaftarkan di sini diizinkan untuk menyimpan data ke database.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_code',
        'customer_name',
        'phone_number',     // Nomor WhatsApp pelanggan
        'product_name',
        'qty',
        'total_price',
        'dp_amount',        // Nominal DP (Uang Muka)
        'payment_proof',    // Bukti transfer DP dari pelanggan
        'status',
        'customer_image',   // Gambar desain utama dari pelanggan
        'production_photo', // Foto bukti perkembangan produksi dari Staff (Sudah Sinkron)
        'order_notes',       // Catatan detail spesifikasi (ukuran, warna kain, dll)
        'additional_file'    // File pendukung (data excel ukuran/arsip logo tambahan)
    ];

    /**
     * Atribut yang harus dikonversi ke tipe data tertentu (Data Casting).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'additional_file' => 'array', // Mengonversi data JSON di database menjadi array secara otomatis
    ];

    /**
     * Relasi ke model Payment (One-to-Many).
     * Satu pesanan (Order) dapat memiliki banyak riwayat transaksi/pembayaran.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
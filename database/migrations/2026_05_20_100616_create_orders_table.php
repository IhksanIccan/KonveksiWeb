<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique(); // Contoh: #ORD-001
            $table->string('customer_name');
            $table->string('phone_number', 20); // No WhatsApp
            $table->string('product_name');
            $table->integer('qty'); // Jumlah Pcs
            $table->decimal('total_price', 15, 2)->default(0);
            $table->decimal('dp_amount', 15, 2)->default(0); // Uang Muka (DP)
            $table->string('customer_image')->nullable(); // Desain Pelanggan
            
            // ==========================================
            // PERBAIKAN UNTUK MULTI FILE (BANYAK UPLOAD)
            // ==========================================
            $table->text('order_notes')->nullable(); // Menyimpan teks catatan pelanggan
            $table->text('additional_file')->nullable(); // <-- UBAH JADI TEXT AGAR MUAT BANYAK FILE
            
            $table->string('payment_proof')->nullable(); // Bukti Transfer
            $table->string('production_photo')->nullable(); // Foto Produksi
            $table->string('status')->default('Menunggu Verifikasi'); // Status Pesanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
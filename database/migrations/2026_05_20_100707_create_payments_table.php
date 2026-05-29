<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        // Menghubungkan pembayaran ke id pesanan di tabel orders
        $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
        $table->string('bank_name');
        $table->decimal('amount', 15, 2);
        $table->string('proof_of_payment'); // Untuk menyimpan nama file foto resi
        $table->string('status')->default('Menunggu Konfirmasi'); // Menunggu Konfirmasi, Diterima, Ditolak
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

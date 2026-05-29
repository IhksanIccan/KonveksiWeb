<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Product; 

// Import Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;

// Import Controller Staff
use App\Http\Controllers\StaffProduksiController;

// Import Controller Frontend (Pelanggan)
use App\Http\Controllers\FrontendOrderController;

// ==========================================
// ROUTE HALAMAN UTAMA (MENAMPILKAN PRODUK DINAMIS)
// ==========================================
Route::get('/', function () {
    // Mengambil 4 produk terbaru dari database yang diinput admin
    $products = Product::latest()->take(4)->get(); 
    
    return view('welcome', compact('products'));
});

// ==========================================
// ROUTE HALAMAN PELANGGAN (TANPA LOGIN)
// ==========================================
// 1. Menyimpan pesanan dari formulir halaman depan
Route::post('/pesan-konveksi', [FrontendOrderController::class, 'store'])->name('frontend.pesan.store');

// Menampilkan halaman detail produk
Route::get('/produk/{id}', [FrontendOrderController::class, 'showProduct'])->name('frontend.produk.show');

// 2. Halaman "Pesanan Saya" (Tampilan Form Pencarian)
Route::get('/pesanan-saya', [FrontendOrderController::class, 'trackingPage'])->name('frontend.pesanan.index');

// 3. Proses Pencarian Status Pesanan
Route::post('/pesanan-saya/lacak', [FrontendOrderController::class, 'track'])->name('frontend.pesanan.track');

// 4. Menyimpan form kelengkapan data (Hanya menerima data dari tombol Submit / POST)
Route::post('/pesanan-saya/lengkapi/{id}', [FrontendOrderController::class, 'lengkapiData'])->name('frontend.pesanan.lengkapi');

// 5. Menyimpan upload bukti pembayaran DP
Route::post('/pesanan-saya/bayar/{id}', [FrontendOrderController::class, 'bayarDp'])->name('frontend.pesanan.bayar');

// ==========================================
// [PERBAIKAN ERROR 405] Rute Penjaga
// Jika pelanggan tidak sengaja me-refresh halaman setelah submit (metode GET)
// ==========================================

// Ubah dari Route::post(...) menjadi Route::match(['get', 'post'], ...)
Route::match(['get', 'post'], '/pesanan-saya/lacak', [FrontendOrderController::class, 'track'])->name('frontend.pesanan.track');

Route::get('/pesanan-saya/lengkapi/{id}', function () {
    return redirect()->route('frontend.pesanan.index')->with('error', 'Sesi Anda telah diperbarui. Silakan masukkan ulang Kode Pesanan Anda.');
});

Route::get('/pesanan-saya/bayar/{id}', function () {
    return redirect()->route('frontend.pesanan.index')->with('error', 'Sesi Anda telah diperbarui. Silakan masukkan ulang Kode Pesanan Anda.');
});

// ==========================================
// Dashboard Cerdas (Mendeteksi Role Login)
// ==========================================
Route::get('/dashboard', function () {
    // Jika yang login adalah admin, arahkan ke Dashboard Admin
    if (auth()->user()->email == 'admin@gmail.com') {
        return redirect()->route('admin.dashboard');
    }
    
    // Jika yang login BUKAN admin (Staff), arahkan ke Antrean Produksi
    return redirect()->route('staff.produksi.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Profile (Bawaan Laravel)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// ROUTE KHUSUS ADMIN KONVEKSI
// ==========================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Dashboard: /admin/dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Produk (CRUD lengkap)
    Route::resource('produk', ProductController::class);
    
    // Manajemen Pesanan (CRUD lengkap untuk edit status & hapus)
    Route::resource('pesanan', OrderController::class);
    
    // Verifikasi Pembayaran (Bisa untuk update status Terima/Tolak)
    Route::resource('pembayaran', PaymentController::class);

});

// ==========================================
// ROUTE KHUSUS STAFF PRODUKSI
// ==========================================
Route::middleware(['auth'])->prefix('staff')->name('staff.')->group(function () {
    
    // Menggunakan resource untuk memudahkan index, edit, dan update status produksi
    Route::resource('produksi', StaffProduksiController::class)->only([
        'index', 'edit', 'update'
    ]);
    
});

require __DIR__.'/auth.php';
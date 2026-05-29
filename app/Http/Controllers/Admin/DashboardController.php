<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung Total Pesanan
        $totalOrders = Order::count();

        // 2. Menghitung Pesanan Menunggu Verifikasi
        $waitingPayments = Order::where('status', 'Menunggu Verifikasi')->count();

        // 3. Menghitung Pesanan Sedang Diproduksi
        $inProduction = Order::where('status', 'Diproduksi')->count();

        // 4. Menghitung Total Pendapatan Bulan Ini (yang statusnya Selesai/Diproduksi)
        $revenue = Order::whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->sum('total_price');

        // 5. Mengambil 5 Pesanan Masuk Terbaru
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders', 
            'waitingPayments', 
            'inProduction', 
            'revenue', 
            'recentOrders'
        ));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.pesanan.index', compact('orders'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.pesanan.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        // ========================================================
        // 1. VALIDASI DATA
        // ========================================================
        $request->validate([
            'status'      => 'required|in:Menunggu Pembayaran,Menunggu Verifikasi,Terverifikasi,Menunggu Produksi,Diproduksi,Menunggu Pelunasan,Selesai,Dibatalkan',
            'total_price' => 'required|numeric',
            'dp_amount'   => 'required|numeric',
        ]);

        $order = Order::findOrFail($id);

        // ========================================================
        // 2. GEMBOK KEAMANAN: Cek apakah Bukti DP sudah diunggah
        // ========================================================
        $tahapLanjutan = ['Menunggu Produksi', 'Diproduksi', 'Menunggu Pelunasan', 'Selesai'];
        
        if (!$order->payment_proof && in_array($request->status, $tahapLanjutan)) {
            return redirect()->back()->with('error_status', 'Gagal! Status tidak bisa dilanjutkan karena pelanggan belum mengunggah Bukti DP.');
        }
        
        // ========================================================
        // 3. UPDATE DATA OTOMATIS (SISTEM AUTO-LUNAS)
        // ========================================================
        // Jika Admin memverifikasi Pelunasan (Ubah status jadi 'Selesai'),
        // maka nominal "Sudah Dibayar" (DP) otomatis menjadi sama dengan Total Harga!
        if ($request->status == 'Selesai') {
            $nominal_dibayar = $request->total_price;
        } else {
            $nominal_dibayar = $request->dp_amount;
        }

        $order->update([
            'total_price' => $request->total_price,
            'dp_amount'   => $nominal_dibayar,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.pesanan.index')->with('success', 'Data pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        
        return redirect()->route('admin.pesanan.index')->with('success', 'Data pesanan berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffProduksiController extends Controller
{
    /**
     * 1. Menampilkan daftar pesanan yang siap/sedang diproduksi
     */
    public function index()
    {
        $orders = Order::whereIn('status', [
            'Menunggu Produksi', 
            'Diproduksi'        
        ])->latest()->get();
        
        return view('staff.produksi.index', compact('orders'));
    }

    /**
     * 2. Menampilkan Form Edit Status untuk Staff
     */
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('staff.produksi.edit', compact('order'));
    }

    /**
     * 3. Menyimpan Perubahan Status dan Foto Bukti dari Staff
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'status'           => 'required|in:Diproduksi,Menunggu Pelunasan',
            'production_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $order = Order::findOrFail($id);
        
        // 2. Siapkan data update dasar
        $dataToUpdate = [
            'status' => $request->status
        ];

        // ========================================================
        // LOGIKA RESET FORM PELUNASAN (BARU)
        // ========================================================
        // Jika Staff memilih "Produksi Selesai (Serahkan ke Admin)" / Menunggu Pelunasan,
        // maka kosongkan payment_proof agar form upload di layar pelanggan terbuka kembali!
        if ($request->status == 'Menunggu Pelunasan') {
            $dataToUpdate['payment_proof'] = null;
        }

        // 3. Logika Upload Foto Produksi
        if ($request->hasFile('production_photo')) {
            // Hapus file lama jika ada
            if ($order->production_photo && Storage::disk('public')->exists($order->production_photo)) {
                Storage::disk('public')->delete($order->production_photo);
            }

            // Simpan foto baru ke folder: storage/app/public/production/
            $path = $request->file('production_photo')->store('production', 'public');
            $dataToUpdate['production_photo'] = $path;
        }

        // 4. Update Database
        $order->update($dataToUpdate);

        return redirect()->route('staff.produksi.index')->with('success', 'Status pengerjaan pesanan ' . $order->order_code . ' berhasil diperbarui!');
    }
}
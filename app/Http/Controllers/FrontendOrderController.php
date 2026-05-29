<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FrontendOrderController extends Controller
{
    // Fungsi untuk menyimpan pesanan baru dari halaman depan
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number'  => 'required|string|max:20',
            'product_name'  => 'required|string|max:255',
            'qty'           => 'required|integer|min:1',
            'customer_image'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $orderCode = 'ATZ-' . strtoupper(Str::random(5));

        $imagePath = null;
        if ($request->hasFile('customer_image')) {
            $imagePath = $request->file('customer_image')->store('customer_designs', 'public');
        }

        // ==========================================
        // OTOMATISASI HARGA
        // ==========================================
        $product = Product::where('name', $request->product_name)->first();
        $hargaSatuan = $product ? $product->price : 0; 
        $totalPrice = $hargaSatuan * $request->qty;
        $dpAmount = $totalPrice * 0.5; // DP 50%
        // ==========================================

        Order::create([
            'order_code'    => $orderCode,
            'customer_name' => $request->customer_name,
            'phone_number'  => $request->phone_number,
            'product_name'  => $request->product_name,
            'qty'           => $request->qty,
            'total_price'   => $totalPrice, 
            'dp_amount'     => $dpAmount,
            
            // STATUS AWAL DIUBAH MENJADI MENUNGGU VERIFIKASI
            'status'        => 'Menunggu Verifikasi', 
            
            'customer_image'=> $imagePath,
        ]);

        return redirect()->back()->with('order_success', $orderCode);
    }

    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        return view('frontend.produk-detail', compact('product'));
    }

    public function trackingPage()
    {
        return view('frontend.pesanan-saya');
    }

    public function track(Request $request)
{
    $phoneNumber = trim($request->input('phone_number'));

    if ($request->isMethod('post')) {
        $request->validate([
            'phone_number' => 'required|string',
        ]);
    }

    // Hanya mencari berdasarkan nomor telepon dan mengambil yang terbaru
    $order = Order::where('phone_number', $phoneNumber)
                  ->latest()
                  ->first();

    if (!$order) {
        return redirect()->route('frontend.pesanan.index')->with('error', 'Pesanan tidak ditemukan dengan nomor tersebut.');
    }

    return view('frontend.pesanan-saya', compact('order'));
}

    // ====================================================
    // FUNGSI PERBAIKAN: Menyimpan kelengkapan data (Bisa Nambah File)
    // ====================================================
    public function lengkapiData(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'order_notes' => 'required|string',
            'additional_files' => 'nullable|array',
            'additional_files.*' => 'file|mimes:jpeg,png,jpg,pdf,xlsx,xls,doc,docx,zip,rar|max:5120',
        ]);

        // 1. Ambil data file lama yang sudah pernah tersimpan
        $existingFiles = $order->additional_file ?? [];
        if (!is_array($existingFiles)) {
            $existingFiles = [];
        }

        // 2. JIKA CUSTOMER MENGUNGGAH FILE BARU
        if ($request->hasFile('additional_files')) {
            foreach ($request->file('additional_files') as $file) {
                // Pastikan total file gabungan tidak melebihi 5 file!
                if (count($existingFiles) < 5) {
                    $existingFiles[] = $file->store('customer_additional_files', 'public');
                }
            }
            
            // Timpa database dengan daftar file yang sudah digabung
            $order->additional_file = $existingFiles;
        }

        // 3. Simpan catatan terbaru
        $order->order_notes = $request->order_notes;
        $order->save();

        // 4. KUNCI ANTI-REFRESH: Harus pakai return redirect()->route(...)
        return redirect()->route('frontend.pesanan.track', [
            'order_code' => $order->order_code,
            'phone_number' => $order->phone_number
        ])->with('success_lengkapi', 'Data pesanan dan file berhasil ditambahkan & diperbarui!');
    }

    // ====================================================
    // FUNGSI: Upload Bukti Transfer DP/Pelunasan
    // ====================================================
    public function bayarDp(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public'); 

        // 1. Simpan ke tabel Payment agar Admin bisa melihat log transfer
        Payment::create([
            'order_id'         => $order->id,
            'amount'           => $order->dp_amount, 
            'bank_name'        => 'BCA - Konveksi Atzilah', 
            'proof_of_payment' => basename($path), 
            'status'           => 'Menunggu Konfirmasi',
        ]);

        // 2. Update kolom payment_proof di tabel orders
        $order->update([
            'payment_proof' => $path
        ]);

        // 3. Gunakan redirect ke track dengan parameter agar kembali dengan aman
        return redirect()->route('frontend.pesanan.track', [
            'order_code' => $order->order_code,
            'phone_number' => $order->phone_number
        ])->with('success_lengkapi', 'Bukti Transfer berhasil diunggah! Admin akan segera melakukan pengecekan.');
    }
}
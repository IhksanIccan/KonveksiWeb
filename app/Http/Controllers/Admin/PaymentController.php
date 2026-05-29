<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index()
    {
        $latestPaymentIds = Payment::selectRaw('MAX(id) as id')->groupBy('order_id')->pluck('id');
        $payments = Payment::with('order')->whereIn('id', $latestPaymentIds)->latest()->get();

        return view('admin.pembayaran.index', compact('payments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Diterima,Ditolak']);
        $payment = Payment::findOrFail($id);
        
        $payment->update(['status' => $request->status]);
        $order = Order::find($payment->order_id);

        if ($order) {
            // JIKA DITERIMA
            if ($request->status == 'Diterima') {
                if ($request->has('is_pelunasan') && $request->is_pelunasan == '1') {
                    $order->update(['dp_amount' => $order->total_price, 'status' => 'Selesai']);
                } else {
                    $order->update(['status' => 'Menunggu Produksi']);
                }
            } 
            // JIKA DITOLAK
            else {
                // 1. Hapus gambar resi yang buram/salah dari server
                if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                    Storage::disk('public')->delete($order->payment_proof);
                }

                // 2. KOSONGKAN PAYMENT PROOF AGAR FORM UPLOAD MUNCUL LAGI DI CUSTOMER
                if ($request->has('is_pelunasan') && $request->is_pelunasan == '1') {
                    $order->update([
                        'status'        => 'Menunggu Pelunasan',
                        'payment_proof' => null // INI YANG MEMBUAT FORM TERBUKA LAGI
                    ]);
                } else {
                    $order->update([
                        'status'        => 'Menunggu Pembayaran', 
                        'payment_proof' => null // INI YANG MEMBUAT FORM TERBUKA LAGI
                    ]);
                }   
            }
        }

        return redirect()->route('admin.pembayaran.index')->with('success', 'Validasi pembayaran berhasil diproses sistem!');
    }
}
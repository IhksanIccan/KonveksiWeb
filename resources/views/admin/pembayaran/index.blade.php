@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Konveksi')

@section('content')

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

    <div>

        <h1 class="text-2xl font-semibold text-gray-800">
            Verifikasi Pembayaran
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Periksa bukti transfer pelanggan untuk pembayaran DP maupun pelunasan.
        </p>

    </div>

</div>

@if(session('success'))

    <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center shadow-sm text-sm">

        <i class="fa-solid fa-circle-check mr-2"></i>

        {{ session('success') }}

    </div>

@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead>

                <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider">

                    <th class="px-6 py-4">
                        ID Pesanan
                    </th>

                    <th class="px-6 py-4">
                        Pelanggan & Tahap
                    </th>

                    <th class="px-6 py-4">
                        Bank
                    </th>

                    <th class="px-6 py-4">
                        Nominal
                    </th>

                    <th class="px-6 py-4 text-center">
                        Bukti Transfer
                    </th>

                    <th class="px-6 py-4 text-center">
                        Status / Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="text-sm divide-y divide-gray-100">

                @forelse ($payments as $pay)

                @php

                    $semuaResi = \App\Models\Payment::where('order_id', $pay->order_id)
                        ->orderBy('id', 'asc')
                        ->get();

                    $dpDiterima = $semuaResi->where('status', 'Diterima')->first();

                    $isPelunasan = ($dpDiterima && $pay->id > $dpDiterima->id);

                @endphp

                <tr class="hover:bg-gray-50 transition-colors">

                    <!-- ID Pesanan -->
                    <td class="px-6 py-4 text-primary font-medium">

                        {{ $pay->order->order_code ?? '-' }}

                    </td>

                    <!-- Pelanggan -->
                    <td class="px-6 py-4">

                        <p class="text-gray-800 font-medium">

                            {{ $pay->order->customer_name ?? 'Umum' }}

                        </p>

                        @if(isset($pay->order->status))

                            @if($pay->order->status == 'Selesai')

                                <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-medium bg-green-50 text-green-700 border border-green-200">

                                    <i class="fa-solid fa-circle-check mr-1"></i>

                                    Pesanan Lunas

                                </span>

                            @elseif($isPelunasan)

                                <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-medium bg-orange-50 text-orange-700 border border-orange-200">

                                    <i class="fa-solid fa-money-bill-wave mr-1"></i>

                                    Tahap Pelunasan

                                </span>

                            @else

                                <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-200">

                                    <i class="fa-solid fa-file-invoice-dollar mr-1"></i>

                                    Tahap DP

                                </span>

                            @endif

                        @endif

                    </td>

                    <!-- Bank -->
                    <td class="px-6 py-4">

                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-50 border border-gray-200 text-xs text-gray-600 uppercase">

                            <i class="fa-solid fa-building-columns mr-1.5 text-gray-400"></i>

                            {{ $pay->bank_name ?? 'Transfer' }}

                        </span>

                    </td>

                    <!-- Nominal -->
                    <td class="px-6 py-4">

                        @if(isset($pay->order))

                            @if($pay->order->status == 'Selesai')

                                <p class="text-[10px] uppercase tracking-wider text-green-600 mb-1">
                                    Total Lunas
                                </p>

                                <p class="text-green-700 font-medium">
                                    Rp {{ number_format($pay->order->total_price, 0, ',', '.') }}
                                </p>

                            @elseif($isPelunasan)

                                <p class="text-[10px] uppercase tracking-wider text-gray-500 mb-1">
                                    Sisa Pelunasan
                                </p>

                                <p class="text-orange-600 font-medium">
                                    Rp {{ number_format($pay->order->total_price - $pay->order->dp_amount, 0, ',', '.') }}
                                </p>

                            @else

                                <p class="text-[10px] uppercase tracking-wider text-gray-500 mb-1">
                                    DP 50%
                                </p>

                                <p class="text-gray-800 font-medium">
                                    Rp {{ number_format($pay->order->dp_amount, 0, ',', '.') }}
                                </p>

                            @endif

                        @else

                            <p class="text-gray-800 font-medium">
                                Rp 0
                            </p>

                        @endif

                    </td>

                    <!-- Bukti -->
                    <td class="px-6 py-4 text-center">

                        <a href="{{ asset('storage/payments/' . $pay->proof_of_payment) }}"
                           target="_blank"
                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-gray-50 border border-gray-200 text-primary hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm">

                            <i class="fa-solid fa-image"></i>

                        </a>

                    </td>

                    <!-- Aksi -->
                    <td class="px-6 py-4 text-center">

                        @if($pay->status == 'Menunggu Konfirmasi')

                            <div class="flex items-center justify-center gap-2">

                                <!-- Terima -->
                                <form action="{{ route('admin.pembayaran.update', $pay->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="status" value="Diterima">

                                    <input type="hidden"
                                           name="is_pelunasan"
                                           value="{{ $isPelunasan ? 1 : 0 }}">

                                    <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-all text-xs shadow-sm">

                                        <i class="fa-solid fa-check mr-1.5"></i>

                                        Terima

                                    </button>

                                </form>

                                <!-- Tolak -->
                                <form action="{{ route('admin.pembayaran.update', $pay->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Tolak bukti pembayaran ini?');">

                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="status" value="Ditolak">

                                    <input type="hidden"
                                           name="is_pelunasan"
                                           value="{{ $isPelunasan ? 1 : 0 }}">

                                    <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white transition-all text-xs shadow-sm">

                                        <i class="fa-solid fa-xmark mr-1.5"></i>

                                        Tolak

                                    </button>

                                </form>

                            </div>

                        @elseif($pay->status == 'Diterima')

                            <div class="inline-flex flex-col items-center text-green-600">

                                <i class="fa-solid fa-circle-check text-lg"></i>

                                <span class="text-[10px] uppercase mt-1 tracking-wider">
                                    Diterima
                                </span>

                            </div>

                        @elseif($pay->status == 'Ditolak')

                            <div class="inline-flex flex-col items-center text-red-600">

                                <i class="fa-solid fa-circle-xmark text-lg"></i>

                                <span class="text-[10px] uppercase mt-1 tracking-wider">
                                    Ditolak
                                </span>

                            </div>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="px-6 py-16 text-center text-gray-500">

                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 border border-gray-100 mb-4">

                            <i class="fa-solid fa-receipt text-3xl text-gray-300"></i>

                        </div>

                        <p class="text-gray-600 font-medium">
                            Belum Ada Transaksi
                        </p>

                        <p class="text-sm mt-1 text-gray-400">
                            Belum ada pembayaran yang perlu diverifikasi.
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
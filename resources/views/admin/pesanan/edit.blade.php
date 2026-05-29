@extends('layouts.admin')

@section('title', 'Edit Pesanan - Konveksi Atzilah')

@section('content')

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

    <div>
        <h1 class="text-2xl font-semibold text-gray-800">
            Verifikasi & Edit Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola harga dan teruskan pesanan ke tim produksi.
        </p>

    </div>

    <a href="{{ route('admin.pesanan.index') }}"
       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm shadow-sm">

        <i class="fa-solid fa-arrow-left mr-2"></i>
        Kembali

    </a>

</div>

@if(session('error_status'))

    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg text-sm flex items-center shadow-sm">

        <i class="fa-solid fa-triangle-exclamation mr-3 text-lg"></i>

        {{ session('error_status') }}

    </div>

@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-6 h-fit">

        <!-- Ringkasan -->
        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200/70 space-y-4 shadow-sm">

            <h3 class="text-sm text-gray-400 uppercase tracking-wider border-b border-gray-200 pb-2 mb-4">
                Ringkasan Pesanan
            </h3>

            <div>
                <p class="text-xs text-gray-500">
                    Kode Pesanan
                </p>

                <p class="text-sm text-gray-800">
                    {{ $order->order_code }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">
                    Nama Pelanggan
                </p>

                <p class="text-sm text-gray-800">
                    {{ $order->customer_name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">
                    Produk yang Dipesan
                </p>

                <p class="text-sm text-gray-800">
                    {{ $order->product_name }}
                </p>
            </div>

            <div class="pt-2 border-t border-gray-200">

                <div class="flex justify-between items-center mb-1">

                    <p class="text-xs text-gray-500">
                        Harga Satuan
                    </p>

                    <p class="text-sm text-gray-800">
                        Rp {{ number_format($order->total_price / $order->qty, 0, ',', '.') }}
                    </p>

                </div>

                <div class="flex justify-between items-center">

                    <p class="text-xs text-gray-500">
                        Total Harga
                    </p>

                    <p class="text-sm text-primary">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>

                </div>

            </div>

            <div class="pt-2 border-t border-gray-200">

                <p class="text-xs text-gray-500">
                    Jumlah (Quantity)
                </p>

                <p class="text-lg text-gray-800">
                    {{ $order->qty }}

                    <span class="text-xs text-gray-600">
                        Pcs
                    </span>
                </p>

            </div>

        </div>

    </div>

    <!-- Form -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('admin.pesanan.update', $order->id) }}"
              method="POST"
              id="editForm">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                <!-- Kalkulator -->
                <div class="bg-blue-50/50 p-5 rounded-xl border border-blue-100 shadow-inner">

                    <p class="text-xs text-blue-800 uppercase tracking-wider mb-4">

                        <i class="fa-solid fa-calculator mr-1.5"></i>

                        Kalkulator Harga Otomatis

                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        <!-- Harga Satuan -->
                        <div>

                            <label class="block text-xs text-gray-700 mb-1">
                                Harga Satuan (Rp)
                            </label>

                            <div class="relative">

                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">

                                    <span class="text-gray-500 text-sm">
                                        Rp
                                    </span>

                                </div>

                                <input type="number"
                                       id="harga_satuan"
                                       step="any"
                                       class="w-full pl-9 pr-3 py-2.5 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all text-gray-800"
                                       placeholder="0">

                            </div>

                        </div>

                        <!-- Total Harga -->
                        <div>

                            <label class="block text-xs text-gray-700 mb-1">
                                Total Harga (Rp)
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   id="total_price"
                                   name="total_price"
                                   value="{{ $order->total_price }}"
                                   class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-gray-700 bg-gray-100 cursor-not-allowed focus:outline-none"
                                   readonly
                                   required>

                        </div>

                        <!-- DP -->
                        <div>

                            <label class="block text-xs text-gray-700 mb-1">
                                Wajib DP 50% (Rp)
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   id="dp_amount"
                                   name="dp_amount"
                                   value="{{ $order->dp_amount }}"
                                   class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-red-600 bg-gray-100 cursor-not-allowed focus:outline-none"
                                   readonly
                                   required>

                        </div>

                    </div>

                </div>

                <!-- Status -->
                <div>

                    <label for="status"
                           class="block text-sm text-gray-700 mb-2">

                        Tindakan Verifikasi
                        <span class="text-red-500">*</span>

                    </label>

                    @if($order->status == 'Menunggu Verifikasi')

                        <div class="relative max-w-md">

                            <select id="status"
                                    name="status"
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none appearance-none bg-white text-gray-700 cursor-pointer">

                                <option value="{{ $order->status }}"
                                        selected
                                        hidden>

                                    Pilih Tindakan...

                                </option>

                                <option value="Menunggu Pembayaran">
                                    Verifikasi Disetujui (Kirim Tagihan ke Pelanggan)
                                </option>

                                <option value="Dibatalkan"
                                        class="text-red-600">

                                    Batalkan Pesanan

                                </option>

                            </select>

                            <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>

                        </div>

                        <p class="text-[11px] text-gray-500 mt-2">
                            *Pilih tindakan di atas untuk melanjutkan.
                        </p>

                    @else

                        <div class="p-4 bg-gray-100 rounded-lg border border-gray-200 text-sm text-gray-600 flex items-center">

                            <i class="fa-solid fa-lock mr-2 text-gray-400"></i>

                            Pesanan ini sudah diproses
                            (Status saat ini:
                            <strong>{{ $order->status }}</strong>)

                        </div>

                    @endif

                </div>

                <!-- Button -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">

                    @if($order->status == 'Menunggu Verifikasi')

                        <button type="submit"
                                class="inline-flex items-center px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-[#5a0320] transition-colors shadow-sm">

                            <i class="fa-solid fa-floppy-disk mr-2"></i>

                            Simpan Data

                        </button>

                    @else

                        <button type="button"
                                disabled
                                class="inline-flex items-center px-6 py-2.5 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed">

                            <i class="fa-solid fa-lock mr-2"></i>

                            Terkunci

                        </button>

                    @endif

                </div>

            </div>

        </form>

    </div>

</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const qty = {{ $order->qty }};

        const hargaInput = document.getElementById('harga_satuan');
        const totalInput = document.getElementById('total_price');
        const dpInput = document.getElementById('dp_amount');

        if (totalInput.value > 0) {
            hargaInput.value = totalInput.value / qty;
        }

        hargaInput.addEventListener('input', function () {

            const hrg = parseFloat(this.value) || 0;

            const total = hrg * qty;

            totalInput.value = total;

            dpInput.value = total * 0.5;

        });

    });

</script>

@endsection
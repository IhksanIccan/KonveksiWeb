@extends('layouts.admin')

@section('title', 'Dashboard - Admin Konveksi')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    .font-poppins {
        font-family: 'Poppins', sans-serif;
    }
</style>

<div class="font-poppins">

    <!-- Header -->
    <div class="mb-8">

        <h1 class="text-2xl font-semibold text-gray-800">
            Overview Dashboard
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Pantau aktivitas pemesanan dan produksi hari ini.
        </p>

    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        <!-- Total Pesanan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition-all duration-300">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-semibold text-gray-500">
                        Total Pesanan
                    </p>

                    <h3 class="text-2xl font-medium text-gray-800 mt-2">
                        {{ $totalOrders }}
                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl bg-primaryLight flex items-center justify-center">

                    <img src="{{ asset('image/icon/pesanan.png') }}"
                        alt="Total Pesanan"
                        class="w-6 h-6 object-contain">

                </div>

            </div>

        </div>

        <!-- Menunggu Verifikasi -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition-all duration-300">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-semibold text-gray-500">
                        Menunggu Verifikasi
                    </p>

                    <h3 class="text-2xl font-medium text-gray-800 mt-2">
                        {{ $waitingPayments }}
                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center">

                    <img src="{{ asset('image/icon/Verifikasi.png') }}"
                        alt="Menunggu Verifikasi"
                        class="w-6 h-6 object-contain">

                </div>

            </div>

        </div>

        <!-- Sedang Diproduksi -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition-all duration-300">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-semibold text-gray-500">
                        Sedang Diproduksi
                    </p>

                    <h3 class="text-2xl font-medium text-gray-800 mt-2">
                        {{ $inProduction }}
                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">

                    <img src="{{ asset('image/icon/produksi.png') }}"
                        alt="Sedang Diproduksi"
                        class="w-6 h-6 object-contain">

                </div>

            </div>

        </div>

        <!-- Pendapatan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition-all duration-300">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-semibold text-gray-500">
                        Pendapatan Bulan Ini
                    </p>

                    <h3 class="text-xl font-medium text-gray-800 mt-2">
                        Rp {{ number_format($revenue, 0, ',', '.') }}
                    </h3>

                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">

                    <img src="{{ asset('image/icon/pendapatan.png') }}"
                        alt="Pendapatan"
                        class="w-6 h-6 object-contain">

                </div>

            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- Header Table -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">

            <div>

                <h2 class="text-lg font-medium text-gray-800">
                    Pesanan Masuk Terbaru
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Daftar pesanan terbaru pelanggan.
                </p>

            </div>

            <a href="{{ route('admin.pesanan.index') }}"
                class="inline-flex items-center text-sm text-primary hover:text-primaryHover transition-colors">

                Lihat Semua
                <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>

            </a>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>

                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-xs uppercase tracking-wider">

                        <th class="px-6 py-4 font-medium">
                            ID Pesanan
                        </th>

                        <th class="px-6 py-4 font-medium">
                            Pelanggan
                        </th>

                        <th class="px-6 py-4 font-medium">
                            Produk
                        </th>

                        <th class="px-6 py-4 font-medium text-center">
                            Jumlah
                        </th>

                        <th class="px-6 py-4 font-medium">
                            Total Harga
                        </th>

                        <th class="px-6 py-4 font-medium text-center">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">

                    @forelse ($recentOrders->groupBy(function($item) {
                        return $item->created_at->format('d F Y');
                    }) as $date => $ordersGroup)

                        <!-- Tanggal -->
                        <tr class="bg-gray-50/70 border-y border-gray-100">

                            <td colspan="6"
                                class="px-6 py-3 text-xs text-gray-600 uppercase tracking-wider font-medium">

                                <i class="fa-regular fa-calendar-days mr-2 text-primary"></i>
                                {{ $date }}

                            </td>

                        </tr>

                        @foreach($ordersGroup as $order)

                        <tr class="hover:bg-gray-50/60 transition-colors duration-200">

                            <td class="px-6 py-4 text-gray-700 font-medium">
                                {{ $order->order_code }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $order->customer_name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $order->product_name }}
                            </td>

                            <td class="px-6 py-4 text-center text-gray-700">
                                {{ $order->qty }} Pcs
                            </td>

                            <td class="px-6 py-4 text-gray-800 font-medium">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                @if(in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Verifikasi']))

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                        <i class="fa-solid fa-clock mr-1.5 text-[10px]"></i>
                                        {{ $order->status }}
                                    </span>

                                @elseif($order->status == 'Terverifikasi')

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                        <i class="fa-solid fa-file-invoice-dollar mr-1.5 text-[10px]"></i>
                                        {{ $order->status }}
                                    </span>

                                @elseif($order->status == 'Menunggu Produksi')

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <i class="fa-solid fa-hourglass-half mr-1.5 text-[10px]"></i>
                                        Menunggu Produksi
                                    </span>

                                @elseif(in_array($order->status, ['Diproduksi', 'Sedang Diproduksi']))

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-scissors mr-1.5 text-[10px]"></i>
                                        Sedang Diproduksi
                                    </span>

                                @elseif($order->status == 'Selesai')

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-box-check mr-1.5 text-[10px]"></i>
                                        {{ $order->status }}
                                    </span>

                                @else

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                        <i class="fa-solid fa-xmark mr-1.5 text-[10px]"></i>
                                        {{ $order->status }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    @empty

                        <tr>

                            <td colspan="6"
                                class="px-6 py-16 text-center">

                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 border border-gray-100 mb-4">
                                    <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>
                                </div>

                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada pesanan masuk.
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Pesanan terbaru akan muncul di sini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Konveksi')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-semibold text-gray-800">
            Manajemen Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola semua transaksi dan pantau status produksi pelanggan.
        </p>
</div>

@if(session('success'))

    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center shadow-sm text-sm">

        <i class="fa-solid fa-circle-check mr-2"></i>

        {{ session('success') }}

    </div>

@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100">

    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-xl">

        <h2 class="text-lg text-gray-800">
            Data Pesanan Pelanggan
        </h2>

        <span class="text-sm text-gray-500">
            Total:
            <span class="text-primary">
                {{ $orders->count() }}
            </span>
            Pesanan
        </span>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead>

                <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider">

                    <th class="px-6 py-4">
                        ID Pesanan
                    </th>

                    <th class="px-6 py-4">
                        Pelanggan
                    </th>

                    <th class="px-6 py-4">
                        No. WhatsApp
                    </th>

                    <th class="px-6 py-4">
                        Produk
                    </th>

                    <th class="px-6 py-4 text-center">
                        Jumlah
                    </th>

                    <th class="px-6 py-4">
                        Total & Pembayaran
                    </th>

                    <th class="px-6 py-4 text-center">
                        Status Saat Ini
                    </th>

                    <th class="px-6 py-4 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="text-sm divide-y divide-gray-100">

                @forelse ($orders as $order)

                    <tr class="hover:bg-gray-50 transition-colors">

                        <!-- ID -->
                        <td class="px-6 py-4 text-primary">
                            {{ $order->order_code }}
                        </td>

                        <!-- Customer -->
                        <td class="px-6 py-4 text-gray-700">
                            {{ $order->customer_name }}
                        </td>

                        <!-- WhatsApp -->
                        <td class="px-6 py-4">

                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->phone_number) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 hover:underline">

                                <i class="fa-brands fa-whatsapp text-green-500"></i>

                                {{ $order->phone_number }}

                            </a>

                        </td>

                        <!-- Produk -->
                        <td class="px-6 py-4 text-gray-600">
                            {{ $order->product_name }}
                        </td>

                        <!-- Qty -->
                        <td class="px-6 py-4 text-center text-gray-800">
                            {{ $order->qty }} Pcs
                        </td>

                        <!-- Harga -->
                        <td class="px-6 py-4">

                            <span class="block text-gray-800">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </span>

                            @if($order->status == 'Selesai')

                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] bg-green-50 text-green-700 border border-green-200">

                                    <i class="fa-solid fa-check-double mr-1"></i>
                                    Lunas

                                </span>

                            @elseif(in_array($order->status, ['Menunggu Produksi', 'Diproduksi', 'Sedang Diproduksi', 'Menunggu Pelunasan']))

                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] bg-blue-50 text-blue-700 border border-blue-200">

                                    <i class="fa-solid fa-star-half-stroke mr-1"></i>
                                    DP Masuk

                                </span>

                            @else

                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] bg-red-50 text-red-700 border border-red-200">

                                    <i class="fa-solid fa-circle-xmark mr-1"></i>
                                    Belum Bayar

                                </span>

                            @endif

                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 text-center">

                            @if(in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Verifikasi']))

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-yellow-50 text-yellow-600 border border-yellow-200">

                                    <i class="fa-solid fa-clock mr-1.5"></i>

                                    {{ $order->status }}

                                </span>

                            @elseif($order->status == 'Terverifikasi')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-green-50 text-green-700 border border-green-200">

                                    <i class="fa-solid fa-file-invoice-dollar mr-1.5"></i>

                                    {{ $order->status }}

                                </span>

                            @elseif($order->status == 'Menunggu Produksi')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-indigo-50 text-indigo-600 border border-indigo-200">

                                    <i class="fa-solid fa-hourglass-half mr-1.5"></i>

                                    Menunggu Produksi

                                </span>

                            @elseif(in_array($order->status, ['Diproduksi', 'Sedang Diproduksi']))

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-blue-50 text-blue-700 border border-blue-200">

                                    <i class="fa-solid fa-scissors mr-1.5"></i>

                                    Sedang Diproduksi

                                </span>

                            @elseif($order->status == 'Menunggu Pelunasan')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-orange-50 text-orange-700 border border-orange-200">

                                    <i class="fa-solid fa-money-bill-wave mr-1.5"></i>

                                    Menunggu Pelunasan

                                </span>

                            @elseif($order->status == 'Selesai')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">

                                    <i class="fa-solid fa-box-check mr-1.5"></i>

                                    {{ $order->status }}

                                </span>

                            @else

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-red-50 text-red-700 border border-red-200">

                                    <i class="fa-solid fa-circle-xmark mr-1.5"></i>

                                    {{ $order->status }}

                                </span>

                            @endif

                        </td>

                        <!-- Action -->
                        <td class="px-6 py-4 text-center">

                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('admin.pesanan.edit', $order->id) }}"
                                   title="Edit Pesanan"
                                   class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm">

                                    <i class="fa-solid fa-pen-to-square"></i>

                                </a>

                                <form action="{{ route('admin.pesanan.destroy', $order->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data pesanan ini secara permanen?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            title="Hapus Pesanan"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm">

                                        <i class="fa-solid fa-trash-can"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="px-6 py-16 text-center text-gray-500">

                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 border border-gray-100 mb-4">

                                <i class="fa-solid fa-clipboard-list text-3xl text-gray-300"></i>

                            </div>

                            <p class="text-gray-600">
                                Belum ada data pesanan
                            </p>

                            <p class="text-sm mt-1">
                                Transaksi yang masuk akan tampil di sini.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
@extends('layouts.admin')

@section('title', 'Tugas Produksi - Konveksi')

@section('content')

<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

    <div>
        <h1 class="text-2xl text-gray-800">
            Daftar Antrean Produksi
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola pesanan yang sedang dalam proses produksi konveksi.
        </p>
    </div>

</div>

@if(session('success'))

    <div class="mb-6 px-4 py-3 rounded-xl border border-green-200 bg-green-50 flex items-center text-sm text-green-700 shadow-sm">

        <i class="fa-solid fa-circle-check mr-2"></i>
        {{ session('success') }}

    </div>

@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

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

                    <th class="px-6 py-4 font-medium text-center">
                        Status
                    </th>

                    <th class="px-6 py-4 font-medium text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100 text-sm">

                @forelse ($orders->groupBy(function($item) {
                    return $item->created_at->format('d F Y');
                }) as $date => $ordersGroup)

                    <!-- Tanggal -->
                    <tr class="bg-gray-50/70 border-y border-gray-100">

                        <td colspan="6"
                            class="px-6 py-3 text-xs text-gray-600 uppercase tracking-wider">

                            <i class="fa-regular fa-calendar-days mr-2 text-primary"></i>
                            {{ $date }}

                        </td>

                    </tr>

                    @foreach($ordersGroup as $order)

                    <tr class="hover:bg-gray-50 transition-colors duration-200">

                        <td class="px-6 py-4">

                            <p class="text-sm text-gray-800">
                                {{ $order->order_code }}
                            </p>

                        </td>

                        <td class="px-6 py-4">

                            <p class="text-sm text-gray-700">
                                {{ $order->customer_name }}
                            </p>

                        </td>

                        <td class="px-6 py-4">

                            <p class="text-sm text-gray-600">
                                {{ $order->product_name }}
                            </p>

                        </td>

                        <td class="px-6 py-4 text-center">

                            <span class="text-sm text-gray-800">
                                {{ $order->qty }} Pcs
                            </span>

                        </td>

                        <td class="px-6 py-4 text-center">

                            @if($order->status == 'Menunggu Produksi')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-yellow-50 text-yellow-600 border border-yellow-200">

                                    <i class="fa-solid fa-hourglass-half mr-1.5"></i>
                                    Menunggu

                                </span>

                            @elseif($order->status == 'Sedang Diproduksi' || $order->status == 'Diproduksi')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-blue-50 text-blue-600 border border-blue-200">

                                    <i class="fa-solid fa-scissors mr-1.5"></i>
                                    Diproduksi

                                </span>

                            @elseif($order->status == 'Selesai')

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">

                                    <i class="fa-solid fa-circle-check mr-1.5"></i>
                                    Selesai

                                </span>

                            @else

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-gray-50 text-gray-600 border border-gray-200">

                                    {{ $order->status }}

                                </span>

                            @endif

                        </td>

                        <td class="px-6 py-4 text-center">

                            <a href="{{ route('staff.produksi.edit', $order->id) }}"
                               class="inline-flex items-center px-3 py-2 bg-primary/10 text-primary rounded-lg hover:bg-primary hover:text-white transition-all text-xs">

                                <i class="fa-solid fa-pen-to-square mr-1.5"></i>
                                Update

                            </a>

                        </td>

                    </tr>

                    @endforeach

                @empty

                    <tr>

                        <td colspan="6"
                            class="px-6 py-14 text-center text-gray-500">

                            <div class="flex flex-col items-center justify-center">

                                <div class="w-16 h-16 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center mb-4">

                                    <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>

                                </div>

                                <p class="text-sm text-gray-600">
                                    Belum ada antrean produksi.
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
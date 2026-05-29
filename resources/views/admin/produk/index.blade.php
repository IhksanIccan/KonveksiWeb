@extends('layouts.admin')

@section('title', 'Manajemen Produk - Konveksi Atzilah')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    .font-poppins {
        font-family: 'Poppins', sans-serif;
    }
</style>

<div class="font-poppins">

    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                Manajemen Produk
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola data produk, harga dasar, dan status barang konveksi.
            </p>
        </div>

        <a href="{{ route('admin.produk.create') }}"
            class="inline-flex items-center px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-[#5a0320] transition-all text-sm font-medium shadow-sm">

            <i class="fa-solid fa-plus mr-2 text-xs"></i>
            Tambah Produk

        </a>

    </div>

    <!-- Card Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- Filter -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">

            <div class="relative w-full sm:w-72">

                <select
                    class="w-full border border-gray-200 rounded-xl text-sm px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-gray-600 bg-white transition-all appearance-none">

                    <option value="">Semua Kategori</option>
                    <option value="kaos">Baju Olahraga / Kaos</option>
                    <option value="kemeja">Kemeja / PDH / PDL</option>
                    <option value="jas">Jas Almamater / Jas Lab</option>
                    <option value="aksesoris">Slayer / Selempang / Rompi</option>

                </select>

                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>

            </div>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-xs uppercase tracking-wider">

                        <th class="px-6 py-4 font-medium">
                            Info Produk
                        </th>

                        <th class="px-6 py-4 font-medium">
                            Kategori
                        </th>

                        <th class="px-6 py-4 font-medium">
                            Harga Dasar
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

                    @forelse ($products as $item)

                        <tr class="hover:bg-gray-50 transition-colors duration-200">

                            <!-- Produk -->
                            <td class="px-6 py-4">

                                <a href="{{ route('admin.produk.show', $item->id) }}"
                                    class="flex items-center gap-4 group w-max">

                                    <div
                                        class="w-16 h-16 rounded-xl overflow-hidden border border-gray-200 bg-white shadow-sm flex-shrink-0">

                                        <img src="{{ $item->image_url ? asset('storage/products/' . $item->image_url) : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) . '&background=f3f4f6&color=9ca3af' }}"
                                            alt="{{ $item->name }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                    </div>

                                    <div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-primary transition-colors">
                                            {{ $item->name }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ Str::limit(strip_tags($item->description), 40) }}
                                        </p>

                                    </div>

                                </a>

                            </td>

                            <!-- Kategori -->
                            <td class="px-6 py-4 text-gray-600">
                                Umum
                            </td>

                            <!-- Harga -->
                            <td class="px-6 py-4">

                                <span class="text-sm font-medium text-gray-800">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>

                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 text-center">

                                @if($item->status == 'Tersedia')

                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">

                                        <i class="fa-solid fa-circle-check mr-1.5 text-[10px]"></i>
                                        Tersedia

                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600 border border-red-200">

                                        <i class="fa-solid fa-circle-xmark mr-1.5 text-[10px]"></i>
                                        Kosong

                                    </span>

                                @endif

                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.produk.edit', $item->id) }}"
                                        title="Edit Produk"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white transition-all">

                                        <i class="fa-solid fa-pen-to-square text-sm"></i>

                                    </a>

                                    <form action="{{ route('admin.produk.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            title="Hapus Produk"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-red-600 bg-red-50 hover:bg-red-600 hover:text-white transition-all">

                                            <i class="fa-regular fa-trash-can text-sm"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="px-6 py-16 text-center">

                                <div
                                    class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 border border-gray-100 mb-4">

                                    <i class="fa-solid fa-box-open text-3xl text-gray-300"></i>

                                </div>

                                <p class="text-sm font-medium text-gray-600">
                                    Belum ada produk
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Produk yang ditambahkan akan tampil di sini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">

            <p class="text-sm text-gray-500">

                Total Produk:

                <span class="font-medium text-primary">
                    {{ $products->count() }}
                </span>

            </p>

        </div>

    </div>

</div>

@endsection
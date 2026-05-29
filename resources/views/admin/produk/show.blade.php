@extends('layouts.admin')

@section('title', 'Detail Produk - Konveksi Atzilah')

@section('content')

<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

    <div>
        <h1 class="text-2xl font-semibold text-gray-800">
            Detail Produk
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Informasi lengkap mengenai spesifikasi produk konveksi.
        </p>
    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm shadow-sm">

        <i class="fa-solid fa-arrow-left mr-2"></i>
        Kembali

    </a>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-6">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Foto Produk -->
            <div class="lg:col-span-1">

                <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">

                    <img src="{{ $product->image_url ? asset('storage/products/' . $product->image_url) : 'https://ui-avatars.com/api/?name='.urlencode($product->name).'&background=f3f4f6&color=9ca3af' }}"
                         alt="{{ $product->name }}"
                         class="w-full aspect-square object-cover">

                </div>

            </div>

            <!-- Detail -->
            <div class="lg:col-span-2 flex flex-col">

                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">

                    <div>

                        <h2 class="text-2xl text-gray-800">
                            {{ $product->name }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Produk konveksi custom berkualitas.
                        </p>

                    </div>

                    <div>

                        @if($product->status == 'Tersedia')

                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">

                                <i class="fa-solid fa-circle-check mr-1.5"></i>
                                Tersedia

                            </span>

                        @else

                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-normal bg-red-50 text-red-700 border border-red-200">

                                <i class="fa-solid fa-circle-xmark mr-1.5"></i>
                                Kosong

                            </span>

                        @endif

                    </div>

                </div>

                <!-- Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">

                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5">

                        <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">
                            Harga Dasar
                        </p>

                        <h3 class="text-xl text-primary">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h3>

                    </div>

                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5">

                        <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">
                            Status Produk
                        </p>

                        <h3 class="text-base text-gray-800">
                            {{ $product->status }}
                        </h3>

                    </div>

                </div>

                <!-- Deskripsi -->
                <div class="border-t border-gray-100 pt-6 flex-1">

                    <h3 class="text-sm text-gray-700 uppercase tracking-wider mb-4">
                        Deskripsi Lengkap
                    </h3>

                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 text-sm text-gray-700 leading-relaxed whitespace-pre-line">

                        {{ $product->description ?? 'Belum ada deskripsi untuk produk ini.' }}

                    </div>

                </div>

                <!-- Action -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap items-center gap-3">

                    <a href="{{ route('admin.produk.edit', $product->id) }}"
                       class="inline-flex items-center px-5 py-2.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors text-sm shadow-sm">

                        <i class="fa-solid fa-pen-to-square mr-2"></i>
                        Edit Produk

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
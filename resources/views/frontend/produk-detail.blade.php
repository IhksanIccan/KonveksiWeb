<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} - Konveksi Atzilah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6E0428',
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-700 antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm h-20 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-50 border-b border-gray-100">

        <div class="flex items-center gap-3">

            <div class="w-11 h-11 bg-primary text-white rounded-2xl flex items-center justify-center shadow-md">
                <i class="fa-solid fa-shirt"></i>
            </div>

            <div class="leading-tight">
                <a href="/" class="text-xl font-semibold text-gray-800 tracking-wide block">
                    Konveksi
                </a>

                <span class="text-[10px] font-medium text-gray-400 uppercase tracking-[0.2em]">
                    Atzilah Mamuju
                </span>
            </div>

        </div>

        <div class="flex items-center gap-6">

            <a href="/"
               class="text-[13px] font-medium text-gray-400 hover:text-primary transition-colors hidden sm:block tracking-wide">

                <i class="fa-solid fa-house mr-1.5"></i>
                Beranda

            </a>

            <a href="{{ route('frontend.pesanan.index') }}"
               class="text-[13px] font-medium text-gray-400 hover:text-primary transition-colors tracking-wide">

                <i class="fa-solid fa-magnifying-glass mr-1.5"></i>
                Lacak Pesanan

            </a>

        </div>

    </nav>

    <!-- Main -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 py-10 sm:py-16">

        <!-- Breadcrumb -->
        <div class="flex items-center text-[11px] font-medium text-gray-400 tracking-widest uppercase mb-8">

            <a href="/" class="hover:text-primary transition-colors">
                Beranda
            </a>

            <span class="mx-3">/</span>

            <a href="/#produk" class="hover:text-primary transition-colors">
                Produk
            </a>

            <span class="mx-3">/</span>

            <span class="text-primary truncate max-w-[220px]">
                {{ $product->name }}
            </span>

        </div>

        <!-- Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">

            <div class="grid grid-cols-1 lg:grid-cols-2">

                <!-- Image -->
                <div class="relative bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-8 sm:p-12 min-h-[500px]">

                    @if($product->status == 'Tersedia')

                        <div class="absolute top-6 left-6 bg-emerald-500 text-white px-4 py-2 rounded-full text-[11px] font-semibold z-10 shadow-md flex items-center uppercase tracking-widest">

                            <i class="fa-solid fa-check mr-2"></i>
                            Tersedia

                        </div>

                    @else

                        <div class="absolute top-6 left-6 bg-red-500 text-white px-4 py-2 rounded-full text-[11px] font-semibold z-10 shadow-md flex items-center uppercase tracking-widest">

                            <i class="fa-solid fa-xmark mr-2"></i>
                            Kosong

                        </div>

                    @endif

                    @if($product->image_url)

                        <img src="{{ asset('storage/products/' . $product->image_url) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-auto max-h-[520px] object-contain rounded-3xl drop-shadow-md hover:scale-105 transition-transform duration-700">

                    @else

                        <div class="flex flex-col items-center justify-center text-gray-300">

                            <div class="w-36 h-36 bg-white rounded-full flex items-center justify-center shadow-sm mb-5">

                                <i class="fa-solid fa-image text-6xl"></i>

                            </div>

                            <span class="text-[13px] font-light tracking-wide">
                                Belum ada foto produk
                            </span>

                        </div>

                    @endif

                </div>

                <!-- Detail -->
                <div class="p-8 sm:p-12 flex flex-col justify-center">

                    <div class="mb-6">

                        <p class="text-primary text-[11px] uppercase tracking-[0.3em] mb-3 font-medium">
                            Produk Konveksi
                        </p>

                        <h1 class="text-3xl sm:text-4xl font-semibold text-gray-800 tracking-wide leading-tight">

                            {{ $product->name }}

                        </h1>

                    </div>

                    <!-- Price -->
                    <div class="mb-8 pb-8 border-b border-gray-100">

                        <span class="text-4xl font-light text-primary tracking-tight">

                            Rp {{ number_format($product->price, 0, ',', '.') }}

                        </span>

                        <span class="text-sm font-medium text-gray-400 ml-1 tracking-wide">
                            / pcs
                        </span>

                    </div>

                    <!-- Description -->
                    <div class="mb-10">

                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-700 mb-4">

                            Detail & Deskripsi Produk

                        </h3>

                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 text-sm text-gray-600 leading-relaxed whitespace-pre-line">

                            {{ $product->description }}

                        </div>

                    </div>

                    <!-- Info -->
                    <div class="grid grid-cols-2 gap-4 mb-10">

                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-gray-400 mb-2">
                                Status Produk
                            </p>

                            <h4 class="font-semibold text-gray-800">
                                {{ $product->status }}
                            </h4>

                        </div>

                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5">

                            <p class="text-xs uppercase tracking-wider text-gray-400 mb-2">
                                Kategori
                            </p>

                            <h4 class="font-semibold text-gray-800">
                                Konveksi Custom
                            </h4>

                        </div>

                    </div>

                    <!-- Button -->
                    <div class="mt-auto flex flex-col sm:flex-row gap-4">

                        @if($product->status == 'Tersedia')

                            <a href="{{ url('/?product=' . urlencode($product->name) . '#form-pesan') }}"
                               class="flex-1 px-8 py-4 bg-primary text-white text-[13px] font-medium rounded-2xl hover:bg-[#5a0320] transition-colors shadow-lg shadow-primary/20 flex items-center justify-center tracking-wide group">

                                Pesan Model Ini Sekarang

                                <i class="fa-solid fa-arrow-right ml-2.5 transform group-hover:translate-x-1 transition-transform"></i>

                            </a>

                        @else

                            <button disabled
                                    class="flex-1 px-8 py-4 bg-gray-100 text-gray-400 text-[13px] font-medium rounded-2xl cursor-not-allowed flex items-center justify-center tracking-wide">

                                <i class="fa-solid fa-ban mr-2.5"></i>
                                Sedang Kosong

                            </button>

                        @endif

                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20bertanya%20tentang%20produk%20{{ urlencode($product->name) }}"
                           target="_blank"
                           class="px-6 py-4 bg-emerald-50 text-emerald-600 text-[13px] font-medium rounded-2xl hover:bg-emerald-100 transition-colors flex items-center justify-center border border-emerald-100 tracking-wide">

                            <i class="fa-brands fa-whatsapp text-lg mr-2"></i>
                            Tanya Admin

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="mt-auto">

        <div class="bg-gray-900 text-gray-400 py-8">

            <div class="max-w-7xl mx-auto px-4 sm:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                        <i class="fa-solid fa-shirt text-white"></i>
                    </div>

                    <div>

                        <h3 class="text-sm font-semibold text-white tracking-wide">
                            Konveksi Atzilah
                        </h3>

                        <p class="text-xs text-gray-500">
                            Jasa Konveksi Custom Berkualitas
                        </p>

                    </div>

                </div>

                <p class="text-xs text-gray-500">

                    © {{ date('Y') }} Konveksi Atzilah. All rights reserved.

                </p>

            </div>

        </div>

    </footer>

</body>
</html>
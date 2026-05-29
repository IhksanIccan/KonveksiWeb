<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Konveksi Atzilah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6E0428', // Warna Merah Marun
                        secondary: '#111827', // Dark Gray
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        
        .blob-shape {
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-700 antialiased overflow-x-hidden">

    <!-- Top Bar -->
    <div class="bg-secondary text-white/80 text-[11px] py-2.5 px-4 sm:px-8 flex justify-between items-center hidden md:flex font-light tracking-wide">
        <div class="flex items-center gap-6">
            <span class="flex items-center hover:text-white transition-colors cursor-pointer"><i class="fa-solid fa-envelope mr-2 text-primary"></i> admin@konveksiatzilah.com</span>
            <span class="flex items-center hover:text-white transition-colors cursor-pointer"><i class="fa-solid fa-phone mr-2 text-primary"></i> +62 812 3456 7890</span>
        </div>
        <div class="flex items-center gap-6">
            <span class="flex items-center"><i class="fa-solid fa-globe mr-2"></i> Indonesia <i class="fa-solid fa-chevron-down ml-1 text-[9px]"></i></span>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-sm h-[80px] flex items-center justify-between px-4 sm:px-8 sticky top-0 z-50">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-10 h-10 overflow-hidden rounded-xl border border-gray-100 flex-shrink-0">
                <img src="{{ asset('image/icon/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=KA&background=6E0428&color=fff'" alt="Logo Konveksi" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="leading-tight hidden sm:block">
                <span class="text-[17px] font-semibold text-gray-800 tracking-wide block group-hover:text-primary transition-colors">Konveksi Atzilah</span>
            </div>
        </a>

        <!-- Menu Tengah -->
        <div class="hidden lg:flex items-center gap-8 text-[13px] font-medium text-gray-600 tracking-wide">
            <a href="#" class="text-primary font-semibold">Beranda</a>
            <a href="#tentang" class="hover:text-primary transition-colors">Tentang Kami</a>
            <a href="#produk" class="hover:text-primary transition-colors">Katalog Produk</a>
            <a href="{{ route('frontend.pesanan.index') }}" class="hover:text-primary transition-colors">Lacak Pesanan</a>
            <a href="#lokasi" class="hover:text-primary transition-colors">Lokasi Kami</a>
        </div>

        <!-- Tombol Aksi Kanan -->
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-100 text-gray-500 hover:text-primary hover:bg-red-50 transition-colors" title="Login Admin">
                <i class="fa-regular fa-user"></i>
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-secondary pt-20 pb-32 lg:pt-32 lg:pb-48 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Konveksi Background" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-primary/95 to-primary/80 mix-blend-multiply"></div>
        </div>

        <div class="absolute top-10 left-10 w-20 h-20 border-4 border-white/10 rounded-full z-0 animate-ping"></div>
        <div class="absolute bottom-40 right-20 w-32 h-32 bg-white/5 rounded-full z-0 blur-xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="max-w-2xl text-white">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-8 h-[2px] bg-yellow-400"></span>
                    <p class="text-sm font-medium tracking-widest text-yellow-400 uppercase">Pusat Konveksi & Garment</p>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.1] tracking-wide mb-6">
                    Solusi Terbaik Untuk Kebutuhan Seragam Anda
                </h1>
                <p class="text-white/80 mb-10 text-sm sm:text-base font-light tracking-wide leading-relaxed max-w-lg">
                    Kami melayani pembuatan Kemeja PDH, Kaos Sablon, Jaket, Jas Almamater, hingga Atribut seragam dengan kualitas bahan premium dan jahitan presisi.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#produk" class="px-8 py-3.5 bg-white text-primary text-[13px] font-semibold rounded-lg hover:bg-gray-100 transition-all shadow-lg tracking-wide">
                        Eksplorasi Katalog
                    </a>
                    <a href="#tentang" class="px-8 py-3.5 bg-transparent border border-white/30 text-white text-[13px] font-medium rounded-lg hover:bg-white/10 transition-all tracking-wide flex items-center">
                        Hubungi Kami <i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:flex relative justify-end items-center h-full">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[450px] h-[450px] bg-white/10 blob-shape z-0"></div>
                <img src="{{ asset('image/hero-image.jpg') }}" alt="Estetik Konveksi" class="relative z-10 w-full max-w-[420px] h-[500px] object-cover rounded-[2.5rem] shadow-2xl border-4 border-white/20 transform hover:-translate-y-2 transition-transform duration-500">
                <div class="absolute bottom-16 -left-8 bg-white p-4 sm:p-5 rounded-2xl shadow-2xl flex items-center gap-4 z-20">
                    <div class="w-12 h-12 bg-green-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest mb-0.5">Kualitas</p>
                        <p class="text-[14px] font-bold text-gray-800 tracking-wide">Terjamin 100%</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-10 transform translate-y-1">
            <svg class="relative block w-full h-[50px] md:h-[80px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V0C73.81,35.15,154.2,50.77,227.1,51.84,258.94,52.31,290.57,54.67,321.39,56.44Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </div>

    <!-- About Section -->
    <div id="tentang" class="max-w-7xl mx-auto px-4 sm:px-8 py-20 lg:py-28">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative flex justify-center">
                <div class="absolute inset-0 bg-primary/5 blob-shape transform -translate-x-4 translate-y-4"></div>
                <img src="https://images.unsplash.com/photo-1558098329-a11cff621064?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tentang Konveksi" class="w-full max-w-md h-auto object-cover blob-shape shadow-xl relative z-10">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-xl shadow-lg shadow-primary/30 cursor-pointer z-20 hover:scale-110 transition-transform border-4 border-white">
                    <i class="fa-solid fa-play ml-1"></i>
                </div>
            </div>

            <div>
                <p class="text-[11px] font-semibold text-primary uppercase tracking-[0.2em] mb-2">Tentang Kami</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-5 leading-tight tracking-wide">
                    Mitra Terpercaya Untuk Produksi Pakaian Anda
                </h2>
                <p class="text-gray-500 font-light text-[14px] leading-relaxed mb-8 tracking-wide">
                    Konveksi Atzilah hadir untuk memberikan solusi pembuatan pakaian seragam dengan standar mutu yang tinggi. Kami memahami bahwa pakaian bukan hanya soal kain, melainkan identitas dari institusi Anda.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
                    <ul class="space-y-3">
                        <li class="flex items-center text-[13px] text-gray-700 font-medium tracking-wide">
                            <i class="fa-solid fa-check text-primary mr-3"></i> Kualitas Bahan Premium
                        </li>
                        <li class="flex items-center text-[13px] text-gray-700 font-medium tracking-wide">
                            <i class="fa-solid fa-check text-primary mr-3"></i> Jahitan Rapi & Presisi
                        </li>
                    </ul>
                    <div class="bg-white border border-gray-100 p-4 rounded-2xl shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-800">1,500+</h4>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider font-medium">Pelanggan Puas</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <a href="#produk" class="px-7 py-3 bg-primary text-white text-[13px] font-medium rounded-lg hover:bg-[#5a0320] transition-colors shadow-md">
                        Lihat Katalog <i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-50 text-primary flex items-center justify-center border border-red-100">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-medium tracking-wide uppercase mb-0.5">Hubungi Admin</p>
                            <p class="text-[14px] font-semibold text-gray-800">+62 812-3456-7890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Brands Trust Us Section -->
    <div class="border-y border-gray-100 bg-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <p class="text-center text-[11px] font-medium text-gray-400 uppercase tracking-[0.2em] mb-8">Dipercaya Oleh Berbagai Instansi</p>
            <div class="flex flex-wrap justify-center items-center gap-8 sm:gap-16 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                <i class="fa-brands fa-envato text-4xl text-gray-500 hover:text-green-500 transition-colors cursor-pointer"></i>
                <i class="fa-brands fa-cpanel text-4xl text-gray-500 hover:text-orange-500 transition-colors cursor-pointer"></i>
                <i class="fa-brands fa-digital-ocean text-4xl text-gray-500 hover:text-blue-500 transition-colors cursor-pointer"></i>
                <i class="fa-brands fa-aws text-4xl text-gray-500 hover:text-blue-600 transition-colors cursor-pointer"></i>
                <i class="fa-brands fa-stripe text-4xl text-gray-500 hover:text-indigo-500 transition-colors cursor-pointer"></i>
            </div>
        </div>
    </div>

    <!-- Products / Services Section -->
    <div id="produk" class="bg-gray-50 py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="max-w-xl">
                    <p class="text-[11px] font-semibold text-primary uppercase tracking-[0.2em] mb-2">Layanan Kami</p>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 leading-tight tracking-wide">
                        Produk Unggulan Konveksi
                    </h2>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $product)
                <a href="{{ route('frontend.produk.show', $product->id) }}" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col h-full relative">
                    <div class="h-48 overflow-hidden bg-gray-100 relative">
                        @if($product->image_url)
                            <img src="{{ asset('storage/products/' . $product->image_url) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="flex items-center justify-center w-full h-full text-gray-300">
                                <i class="fa-solid fa-image text-4xl"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-secondary/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="absolute top-40 left-6 w-12 h-12 bg-primary text-white rounded-lg flex items-center justify-center shadow-md transform group-hover:-translate-y-2 transition-transform duration-300 z-10">
                        <i class="fa-solid fa-shirt text-xl"></i>
                    </div>
                    <div class="p-6 pt-10 flex flex-col flex-grow text-left">
                        <h3 class="font-bold text-gray-800 text-[16px] mb-2 tracking-wide line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-[12px] text-gray-500 font-light mb-4 line-clamp-2 leading-relaxed flex-grow">
                            {{ strip_tags($product->description) }}
                        </p>
                        <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-primary font-semibold text-[14px] tracking-wide">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="text-gray-400 group-hover:text-primary transition-colors">
                                <i class="fa-solid fa-arrow-right-long text-sm"></i>
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-16 bg-white rounded-xl border border-gray-100">
                    <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3"></i>
                    <p class="text-[14px] font-medium text-gray-600 tracking-wide">Belum Ada Katalog Produk</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- CTA Banner Section -->
    <div class="bg-primary py-16 text-center lg:text-left">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 flex flex-col lg:flex-row items-center justify-between gap-8 relative z-10">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-white text-2xl shrink-0 border border-white/20">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div class="text-left text-white">
                    <p class="text-[12px] font-light uppercase tracking-[0.2em] mb-1 opacity-80">Konsultasi Gratis</p>
                    <h3 class="text-2xl sm:text-3xl font-bold tracking-wide">Siap Memulai Produksi? Hubungi Kami!</h3>
                </div>
            </div>
            <a href="https://wa.me/6281234567890" target="_blank" class="px-8 py-3.5 bg-white text-primary text-[13px] font-semibold rounded-lg hover:bg-gray-100 transition-colors shadow-lg tracking-wide shrink-0">
                Minta Penawaran <i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- Work Process Section -->
    <div class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 text-center">
            <p class="text-[11px] font-semibold text-primary uppercase tracking-[0.2em] mb-2">Cara Kerja</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 leading-tight tracking-wide mb-16">
                Proses Kerja Standar Kami
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 relative">
                <div class="hidden lg:block absolute top-8 left-[12.5%] right-[12.5%] h-[2px] bg-gray-100 z-0"></div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mb-6 border-8 border-white shadow-sm">1</div>
                    <h4 class="text-[16px] font-bold text-gray-800 mb-2 tracking-wide">Pilih Layanan</h4>
                    <p class="text-[12px] text-gray-500 font-light leading-relaxed max-w-[200px]">Pilih jenis produk dari katalog atau ajukan desain custom Anda.</p>
                </div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mb-6 border-8 border-white shadow-sm">2</div>
                    <h4 class="text-[16px] font-bold text-gray-800 mb-2 tracking-wide">Konsultasi Desain</h4>
                    <p class="text-[12px] text-gray-500 font-light leading-relaxed max-w-[200px]">Diskusikan bahan, ukuran, dan tenggat waktu dengan admin kami.</p>
                </div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mb-6 border-8 border-white shadow-sm">3</div>
                    <h4 class="text-[16px] font-bold text-gray-800 mb-2 tracking-wide">Pembayaran DP</h4>
                    <p class="text-[12px] text-gray-500 font-light leading-relaxed max-w-[200px]">Lakukan pembayaran awal agar pesanan segera masuk ruang produksi.</p>
                </div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mb-6 border-8 border-white shadow-sm">4</div>
                    <h4 class="text-[16px] font-bold text-gray-800 mb-2 tracking-wide">Hasil Akhir</h4>
                    <p class="text-[12px] text-gray-500 font-light leading-relaxed max-w-[200px]">Barang selesai diproduksi, lunasi sisa pembayaran, dan siap dikirim.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Location / Maps Section -->
    <div id="lokasi" class="bg-gray-50 py-20 lg:py-28 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-12">
                <p class="text-[11px] font-semibold text-primary uppercase tracking-[0.2em] mb-2">Kunjungi Kami</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 leading-tight tracking-wide">
                    Lokasi Workshop Kami
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col lg:flex-row">
                <!-- Info Kontak Kiri -->
                <div class="lg:w-1/3 p-8 sm:p-10 bg-white flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-gray-100">
                    <div class="mb-8">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center text-xl mb-4">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2 tracking-wide">Alamat Workshop</h4>
                        <p class="text-[13px] text-gray-500 font-light leading-relaxed">
                            Mamuju, Sulawesi Barat<br>
                            <span class="italic text-gray-400">(Ikuti petunjuk arah pada peta)</span>
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-gray-50 text-gray-400 rounded-lg flex items-center justify-center border border-gray-100 shrink-0">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-0.5">Jam Buka</p>
                                <p class="text-[13px] font-semibold text-gray-700">Senin - Sabtu (08:00 - 17:00)</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-gray-50 text-gray-400 rounded-lg flex items-center justify-center border border-gray-100 shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-0.5">Telepon / WA</p>
                                <p class="text-[13px] font-semibold text-gray-700">+62 812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Street View Kanan -->
                <div class="lg:w-2/3 h-64 sm:h-96 lg:h-auto bg-gray-200">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!4v1779956132734!6m8!1m7!1s-VKk7xdAmbzGL23voLmvpg!2m2!1d-3.52120821846594!2d119.007099185075!3f313.0763012323466!4f0!5f0.7820865974627469" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Form Pesanan (Sistem JS Hidden by default) -->
    <div id="form-pesan-section" class="bg-gray-50 border-t border-gray-100 py-20 {{ session('order_success') || request()->has('product') ? '' : 'hidden' }}">
        <div class="max-w-4xl mx-auto px-4 sm:px-8 relative">
            
            @if(session('order_success'))
                <!-- Animasi Redirect Otomatis -->
                <div class="bg-white border border-emerald-200 rounded-2xl p-10 text-center shadow-sm relative overflow-hidden">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full mb-6">
                        <i class="fa-solid fa-circle-check text-4xl animate-bounce"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3 tracking-wide">Pesanan Berhasil Dibuat!</h2>
                    <p class="text-gray-500 mb-6 text-[14px] font-light max-w-xl mx-auto leading-relaxed tracking-wide">
                        Mohon tunggu sebentar, Anda akan dialihkan secara otomatis ke halaman <span class="font-medium text-gray-700">Lengkapi Data Pesanan</span>...
                    </p>
                    <div class="flex justify-center items-center gap-2 text-[12px] text-emerald-600 font-medium tracking-widest uppercase">
                        <i class="fa-solid fa-circle-notch fa-spin"></i> Mengalihkan...
                    </div>
                    
                    <script>
                        // Redirect otomatis ke halaman pelacakan setelah 2 detik
                        setTimeout(function() {
                            window.location.href = "{{ route('frontend.pesanan.index') }}";
                        }, 2000);
                    </script>
                </div>
            @else
                <button onclick="hideOrderForm()" class="absolute top-0 right-4 sm:right-8 w-10 h-10 bg-white border border-gray-100 text-gray-400 hover:text-red-500 rounded-full flex items-center justify-center transition-all shadow-sm z-20">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>

                <div class="text-center mb-10">
                    <p class="text-[11px] font-semibold text-primary uppercase tracking-[0.2em] mb-2">Pemesanan</p>
                    <h2 class="text-3xl font-bold text-gray-800 tracking-wide">Mulai Pesanan Baru</h2>
                </div>

                <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-sm border border-gray-100">
                    <form action="{{ route('frontend.pesan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">Nama Lengkap</label>
                                <input type="text" name="customer_name" required placeholder="Misal: Budi Santoso" class="w-full px-5 py-3.5 border border-gray-100 rounded-xl bg-gray-50 text-[13px] font-light focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">No. WhatsApp <span class="text-red-400 font-light">*</span></label>
                                <input type="text" name="phone_number" required placeholder="Misal: 081234567890" class="w-full px-5 py-3.5 border border-gray-100 rounded-xl bg-gray-50 text-[13px] font-light focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">Produk yang Dibuat</label>
                                <input type="text" id="form-product-name" name="product_name" value="{{ request('product') }}" required placeholder="Kemeja PDH Custom" class="w-full px-5 py-3.5 border border-gray-100 rounded-xl bg-gray-50 text-[13px] font-light focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">Jumlah (Pcs)</label>
                                <input type="number" name="qty" min="1" required placeholder="50" class="w-full px-5 py-3.5 border border-gray-100 rounded-xl bg-gray-50 text-[13px] font-light focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none transition-all outline-none">
                            </div>
                        </div>
                        
                        <div class="pt-2">
                            <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">Upload Referensi / Desain</label>
                            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-primary transition-colors relative cursor-pointer bg-gray-50/50">
                                <input type="file" name="customer_image" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="design-upload">
                                <div id="upload-content" class="flex flex-col items-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-300 mb-3"></i>
                                    <p class="text-[13px] font-medium text-gray-600 tracking-wide">Klik atau seret gambar ke sini</p>
                                    <p class="text-[11px] text-gray-400 mt-1 font-light">Format: JPG, PNG</p>
                                </div>
                                <div id="preview-container" class="hidden mt-2">
                                    <img id="image-preview" src="#" alt="Pratinjau" class="max-h-32 mx-auto rounded-lg shadow-sm border border-gray-100">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full py-4 bg-primary text-white font-medium rounded-xl hover:bg-[#5a0320] transition-colors shadow-sm mt-4 text-[13px] tracking-wide flex justify-center items-center">
                            Kirim Pesanan Sekarang <i class="fa-solid fa-paper-plane ml-2.5 text-[11px]"></i>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Javascript untuk Form Pintar -->
    <script>
        function showOrderForm(productName = '') {
            const formSection = document.getElementById('form-pesan-section');
            formSection.classList.remove('hidden');
            if (productName) document.getElementById('form-product-name').value = productName;
            setTimeout(() => { formSection.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
        }

        function hideOrderForm() {
            document.getElementById('form-pesan-section').classList.add('hidden');
        }

        document.getElementById('design-upload')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('upload-content').classList.add('hidden');
                    document.getElementById('preview-container').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        window.addEventListener('DOMContentLoaded', (event) => {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.has('product')) {
                document.getElementById('form-pesan-section').classList.remove('hidden');
                document.getElementById('form-pesan-section').scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>

    <!-- Footer -->
    <footer class="bg-secondary text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-3 group">
                <div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-700 shrink-0">
                    <img src="{{ asset('image/icon/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=KA&background=111827&color=fff'" alt="Logo" class="w-full h-full object-cover">
                </div>
                <span class="text-[12px] font-medium text-gray-300 tracking-[0.2em] uppercase">Konveksi Atzilah</span>
            </div>
            <p class="text-[12px] font-light tracking-wide">&copy; {{ date('Y') }} Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>
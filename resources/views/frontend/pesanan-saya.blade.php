<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan - Konveksi Atzilah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#6E0428' } } } }
    </script>
    <!-- Import Font Poppins -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-700 font-poppins antialiased flex flex-col min-h-screen">

    <!-- Navigasi -->
    <nav class="bg-white shadow-sm h-20 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-50 border-b border-gray-50">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-10 h-10 overflow-hidden rounded-xl border border-gray-100 flex-shrink-0">
                <img src="{{ asset('image/icon/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=KA&background=6E0428&color=fff'" alt="Logo Konveksi" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="leading-tight hidden sm:block">
                <span class="text-[17px] font-semibold text-gray-800 tracking-wide block group-hover:text-primary transition-colors">Konveksi Atzilah</span>
            </div>
        </a>
        <div class="flex items-center gap-6">
            <a href="/" class="text-[13px] font-medium text-gray-400 hover:text-primary transition-colors hidden sm:block tracking-wide">
                <i class="fa-solid fa-house mr-1.5"></i> Beranda
            </a>
            <a href="{{ route('frontend.pesanan.index') }}" class="text-[13px] font-medium text-primary border-b-2 border-primary pb-1 tracking-wide">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Lacak Pesanan
            </a>
        </div>
    </nav>

    <main class="flex-grow max-w-5xl mx-auto w-full px-4 py-10 sm:py-16">
        
        <div class="text-center mb-12">
            <h1 class="text-3xl sm:text-4xl font-semibold text-gray-800 mb-3 tracking-wide">Lacak Pesanan Anda</h1>
            <p class="text-gray-400 max-w-md mx-auto text-sm font-light tracking-wide leading-relaxed">Pantau proses pengerjaan pakaian Anda secara real-time dengan memasukkan data di bawah ini.</p>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 p-6 sm:p-10 mb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-primary opacity-5 rounded-bl-[100px] pointer-events-none"></div>

            @if(session('error'))
                <div class="mb-8 p-4 bg-red-50/50 border-l-4 border-red-400 text-red-600 rounded-r-xl text-[13px] font-medium flex items-center tracking-wide">
                    <i class="fa-solid fa-triangle-exclamation mr-3 text-lg"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('frontend.pesanan.track') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-5 relative z-10 max-w-3xl mx-auto">
                @csrf
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2.5">Masukkan No. WhatsApp Anda</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <i class="fa-brands fa-whatsapp text-gray-300 text-lg"></i>
                        </div>
                        <input type="text" name="phone_number" placeholder="Misal: 08123456789" required class="w-full pl-12 pr-4 py-3.5 border border-gray-100 rounded-2xl bg-gray-50/50 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-gray-600 font-light tracking-wide outline-none hover:bg-gray-50">
                    </div>
                </div>
                <div class="sm:col-span-1 flex items-end mt-2 sm:mt-0">
                    <button type="submit" class="w-full py-3.5 bg-primary text-white font-medium text-[13px] rounded-2xl hover:bg-[#5a0320] transition-colors shadow-sm tracking-wide flex items-center justify-center">
                        <i class="fa-solid fa-search mr-2"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        @if(isset($order))
        
        @php
            $latestPayment = \App\Models\Payment::where('order_id', $order->id)->latest()->first();
            $isRejected = $latestPayment && $latestPayment->status == 'Ditolak';
            
            $pName = strtolower($order->product_name);
            $reqText = []; $reqFile = []; 
            if (str_contains($pName, 'olahraga') || str_contains($pName, 'futsal') || str_contains($pName, 'bola')) {
                $reqFile = ['Upload desain logo / Sponsor'];
                $reqText = ['Daftar ukuran pemesan', 'Pilihan warna kain', 'Daftar nama & nomor punggung'];
            } elseif (str_contains($pName, 'pdl') || str_contains($pName, 'pdh') || str_contains($pName, 'kemeja')) {
                $reqFile = ['Upload File Logo / Desain (Bisa banyak)'];
                $reqText = ['Pilihan jenis bahan', 'Daftar ukuran', 'Daftar nama dada (Jika ada)'];
            } else {
                $reqText = ['Detailkan ukuran, warna, atau catatan khusus'];
            }

            $existingCount = ($order->additional_file && is_array($order->additional_file)) ? count($order->additional_file) : 0;
            $sisaSlot = 5 - $existingCount;
        @endphp

        <div class="bg-white rounded-3xl shadow-lg shadow-gray-200/40 border border-gray-50 overflow-hidden animate-fade-in-up">
            
            <div class="bg-gradient-to-r from-primary to-[#8c0a36] p-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5">
                <div>
                    <p class="text-[10px] text-white/60 font-medium uppercase tracking-[0.2em] mb-1.5">Kode Transaksi</p>
                    <p class="text-3xl font-medium text-white tracking-widest drop-shadow-sm">{{ $order->order_code }}</p>
                </div>
                
                <div>
                    @if($order->status == 'Menunggu Verifikasi')
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/10 text-white backdrop-blur-md border border-white/20 tracking-wide">
                            <i class="fa-solid fa-clock-rotate-left mr-2 animate-pulse"></i> Menunggu Verifikasi
                        </span>
                    @elseif(in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Pelunasan']))
                        @if(!$order->payment_proof && $isRejected)
                            <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-red-500/90 text-white backdrop-blur-md border border-red-400/50 tracking-wide animate-pulse">
                                <i class="fa-solid fa-triangle-exclamation mr-2"></i> Pembayaran Ditolak (Upload Ulang)
                            </span>
                        @elseif($order->status == 'Menunggu Pembayaran')
                            <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/10 text-white backdrop-blur-md border border-white/20 tracking-wide">
                                <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Verifikasi Pembayaran
                            </span>
                        @else
                            <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-orange-500/90 text-white backdrop-blur-md border border-orange-400/50 tracking-wide">
                                <i class="fa-solid fa-money-bill-wave mr-2 animate-bounce"></i> Wajib Pelunasan
                            </span>
                        @endif
                    @elseif($order->status == 'Terverifikasi')
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/90 text-green-700 tracking-wide shadow-sm">
                            <i class="fa-solid fa-clipboard-check mr-2"></i> Terverifikasi
                        </span>
                    @elseif($order->status == 'Menunggu Produksi')
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/10 text-white backdrop-blur-md border border-white/20 tracking-wide">
                            <i class="fa-solid fa-hourglass-half mr-2"></i> Menunggu Produksi
                        </span>
                    @elseif($order->status == 'Diproduksi' || $order->status == 'Sedang Diproduksi')
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/90 text-blue-700 tracking-wide shadow-sm">
                            <i class="fa-solid fa-scissors mr-2"></i> Sedang Diproduksi
                        </span>
                    @elseif($order->status == 'Selesai')
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/90 text-emerald-700 tracking-wide shadow-sm">
                            <i class="fa-solid fa-box-check mr-2"></i> Siap Diambil
                        </span>
                    @else
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-[12px] font-medium bg-white/10 text-white backdrop-blur-md border border-white/20 tracking-wide">
                            <i class="fa-solid fa-circle-xmark mr-2"></i> {{ $order->status }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-50 bg-gray-50/30 border-b border-gray-50">
                <div class="p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center text-gray-300 shrink-0">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest mb-1">Nama Pemesan</p>
                        <p class="text-[14px] font-medium text-gray-700 tracking-wide truncate">{{ $order->customer_name }}</p>
                    </div>
                </div>
                <div class="p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center text-primary/70 shrink-0">
                        <i class="fa-solid fa-shirt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest mb-1">Produk Dipesan</p>
                        <p class="text-[14px] font-medium text-gray-700 tracking-wide truncate">{{ $order->product_name }}</p>
                    </div>
                </div>
                <div class="p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center text-gray-300 shrink-0">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest mb-1">Jumlah</p>
                        <p class="text-[14px] font-medium text-gray-700 tracking-wide">{{ $order->qty }} Pcs</p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <div class="lg:col-span-5 space-y-8">
                    
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="bg-gray-50/50 border-b border-gray-50 px-6 py-4">
                            <p class="text-[11px] text-gray-500 font-medium uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-wallet text-gray-300 mr-2.5"></i> Rincian Keuangan
                            </p>
                        </div>
                        <div class="p-6">
                            @if($order->status == 'Selesai')
                                <div class="flex justify-between items-center p-5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                                    <span class="text-[13px] font-medium text-emerald-700 tracking-wide">Total Tagihan (LUNAS)</span>
                                    <span class="text-xl font-semibold text-emerald-700 tracking-wide">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>
                            @else
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center p-4 rounded-2xl bg-gray-50/50 border border-gray-50">
                                        <span class="text-[12px] text-gray-500 font-medium tracking-wide">Total Biaya</span>
                                        <span class="font-medium text-gray-700 tracking-wide">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-4 rounded-2xl bg-emerald-50/30 border border-emerald-50">
                                        <span class="text-[12px] text-emerald-600 font-medium tracking-wide">Sudah Dibayar (DP)</span>
                                        <span class="font-medium text-emerald-600 tracking-wide">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-5 rounded-2xl bg-primary/5 border border-primary/10 mt-2">
                                        <span class="text-[13px] font-medium text-primary tracking-wide">Sisa Tagihan</span>
                                        <span class="text-xl font-semibold text-primary tracking-wide">Rp {{ number_format($order->total_price - $order->dp_amount, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-8 pt-6 border-t border-gray-50">
                                @if(!$order->payment_proof && $order->status == 'Menunggu Verifikasi')
                                    <div class="p-6 text-center border border-yellow-200 rounded-2xl bg-yellow-50/30">
                                        <i class="fa-regular fa-clock text-yellow-500 text-3xl mb-3 animate-pulse"></i>
                                        <p class="text-[13px] font-medium text-yellow-700 tracking-wide">Menunggu Verifikasi Admin</p>
                                        <p class="text-[11px] text-yellow-600 mt-2 font-light leading-relaxed">Tagihan dan instruksi pembayaran akan muncul setelah pesanan dicek.</p>
                                    </div>

                                @elseif($order->status == 'Selesai')
                                    <div class="py-4 px-5 bg-emerald-50/50 text-emerald-700 text-[13px] font-medium rounded-2xl border border-emerald-100 flex items-center justify-center tracking-wide">
                                        <i class="fa-solid fa-check-double mr-2.5 text-lg"></i> Pesanan Lunas & Siap Diambil
                                    </div>

                                @elseif(in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Pelunasan']))
                                    @if(!$order->payment_proof)
                                        @if($isRejected)
                                            <div class="mb-5 p-5 bg-red-50/50 border border-red-100 rounded-2xl flex items-start">
                                                <i class="fa-solid fa-triangle-exclamation text-red-500 mt-0.5 mr-3 text-lg animate-pulse"></i>
                                                <div>
                                                    <p class="text-[13px] font-medium text-red-700 tracking-wide mb-1">Verifikasi Gagal!</p>
                                                    <p class="text-[11px] text-red-500 font-light leading-relaxed">Bukti transfer sebelumnya ditolak oleh Admin. Silakan unggah ulang bukti yang benar.</p>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="bg-gradient-to-br from-blue-700 to-blue-900 p-6 rounded-3xl shadow-md text-white relative overflow-hidden">
                                            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full transform translate-x-1/3 -translate-y-1/3"></div>
                                            <p class="text-[10px] text-blue-200 font-medium uppercase mb-2 tracking-[0.2em] flex items-center relative z-10">
                                                <i class="fa-solid fa-building-columns mr-2"></i> 
                                                {{ $order->status == 'Menunggu Pelunasan' ? 'Transfer Sisa Pelunasan' : 'Transfer DP Awal (50%)' }}
                                            </p>
                                            <p class="text-3xl font-medium mb-1 tracking-widest relative z-10">1234 5678 90</p>
                                            <p class="text-[11px] text-blue-100 mb-6 font-light tracking-wide relative z-10">a.n <span class="font-medium text-white">Konveksi Atzilah (BCA)</span></p>
                                            
                                            <form action="{{ route('frontend.pesanan.bayar', $order->id) }}" method="POST" enctype="multipart/form-data" class="relative z-10 bg-white/10 p-4 rounded-2xl backdrop-blur-md border border-white/20">
                                                @csrf
                                                <input type="file" name="payment_proof" required accept=".jpg,.jpeg,.png" class="block w-full text-[11px] text-white file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-medium file:bg-white file:text-blue-800 hover:file:bg-blue-50 transition-colors cursor-pointer mb-3 outline-none">
                                                <button type="submit" class="w-full py-3 bg-emerald-500 text-white font-medium text-[12px] tracking-wide rounded-xl hover:bg-emerald-400 transition-colors flex items-center justify-center">
                                                    <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Kirim Bukti Transfer
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="py-4 px-5 bg-gray-50/50 text-gray-500 text-[13px] font-medium tracking-wide rounded-2xl border border-gray-100 flex items-center justify-center">
                                            <i class="fa-solid fa-hourglass-half mr-2 text-primary animate-pulse"></i> Sedang Dicek Admin
                                        </div>
                                    @endif

                                @else
                                    <div class="py-4 px-5 bg-gray-50/50 text-gray-400 text-[12px] font-light tracking-wide rounded-2xl border border-gray-100 flex items-center justify-center text-center">
                                        Pesanan dalam tahap: <span class="font-medium text-gray-600 ml-1">{{ $order->status }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-indigo-50 shadow-sm overflow-hidden">
                        <div class="bg-indigo-50/30 border-b border-indigo-50 px-6 py-4">
                            <p class="text-[11px] text-indigo-700 font-medium uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-camera-retro text-indigo-400 mr-2.5"></i> Update Produksi
                            </p>
                        </div>
                        <div class="p-6">
                            @if($order->production_photo)
                                <a href="{{ asset('storage/' . $order->production_photo) }}" target="_blank" class="block w-full overflow-hidden rounded-2xl bg-gray-50 border border-indigo-50 group relative cursor-pointer">
                                    <img src="{{ asset('storage/' . $order->production_photo) }}" alt="Bukti Produksi" class="w-full h-48 sm:h-56 object-cover group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <span class="text-white text-[11px] font-medium border border-white/50 px-5 py-2 rounded-full backdrop-blur-sm tracking-wide"><i class="fa-solid fa-expand mr-2"></i> Perbesar Foto</span>
                                    </div>
                                </a>
                                <p class="text-[11px] text-center text-gray-400 mt-3 font-light tracking-wide">Foto terbaru dari tim produksi kami.</p>
                            @else
                                <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-2xl p-8 flex flex-col items-center justify-center text-center h-48">
                                    <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center mb-3">
                                        <i class="fa-regular fa-image text-gray-300 text-lg"></i>
                                    </div>
                                    <p class="text-[13px] text-gray-500 font-medium tracking-wide">Belum Ada Update</p>
                                    <p class="text-[11px] text-gray-400 mt-1 font-light tracking-wide">Foto pengerjaan akan tampil di sini.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <div class="lg:col-span-7">
                    <div class="bg-blue-50/30 border border-blue-50 rounded-3xl p-6 sm:p-10 shadow-sm h-full flex flex-col">
                        
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-white text-blue-500 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-blue-100 shrink-0">
                                <i class="fa-solid fa-clipboard-list"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-800 text-lg sm:text-xl tracking-wide">Lengkapi Data Pesanan</h4>
                                <p class="text-[12px] text-gray-500 mt-1 font-light tracking-wide">Lengkapi syarat di bawah agar pesanan diproses.</p>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-2xl p-5 sm:p-6 mb-8 border border-blue-50 shadow-sm">
                            <ul class="space-y-3.5">
                                @foreach($reqText as $text)
                                    <li class="flex items-center text-[13px] {{ $order->order_notes ? 'font-light text-gray-400 line-through' : 'font-medium text-gray-700' }} tracking-wide">
                                        <div class="w-5 h-5 rounded-full {{ $order->order_notes ? 'bg-emerald-50 text-emerald-500' : 'border border-blue-200 bg-blue-50/50' }} flex items-center justify-center mr-3 shrink-0">
                                            @if($order->order_notes) <i class="fa-solid fa-check text-[10px]"></i> @endif
                                        </div>
                                        {{ $text }}
                                    </li>
                                @endforeach

                                @foreach($reqFile as $file)
                                    <li class="flex items-center text-[13px] {{ ($existingCount > 0) ? 'font-light text-gray-400 line-through' : 'font-medium text-gray-700' }} tracking-wide">
                                        <div class="w-5 h-5 rounded-full {{ ($existingCount > 0) ? 'bg-emerald-50 text-emerald-500' : 'border border-blue-200 bg-blue-50/50' }} flex items-center justify-center mr-3 shrink-0">
                                            @if($existingCount > 0) <i class="fa-solid fa-check text-[10px]"></i> @endif
                                        </div>
                                        {{ $file }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        @if(isset($success_lengkapi))
                            <div class="mb-6 p-4 bg-emerald-50/50 border border-emerald-100 text-emerald-600 rounded-2xl text-[13px] font-medium flex items-center tracking-wide">
                                <i class="fa-solid fa-circle-check text-lg mr-2.5"></i> {{ $success_lengkapi }}
                            </div>
                        @endif

                        <form action="{{ route('frontend.pesanan.lengkapi', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 sm:p-8 rounded-3xl border border-blue-50 shadow-sm flex-grow flex flex-col">
                            @csrf
                            <div>
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide">1. Catatan Rincian Pesanan</label>
                                <textarea name="order_notes" rows="4" required class="w-full px-5 py-4 border border-gray-100 rounded-2xl bg-gray-50/50 text-[13px] font-light tracking-wide focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition-all placeholder-gray-400" placeholder="Ketik rincian ukuran, warna, dsb...">{{ $order->order_notes }}</textarea>
                            </div>
                            
                            <div class="flex-grow">
                                <label class="block text-[12px] font-medium text-gray-600 mb-2 tracking-wide flex items-center justify-between">
                                    <span>2. File Tambahan</span>
                                    @if($sisaSlot > 0)
                                        <span class="text-[10px] font-light text-primary bg-primary/5 px-2 py-1 rounded-md border border-primary/10">Bisa nambah {{ $sisaSlot }} file</span>
                                    @else
                                        <span class="text-[10px] font-medium text-red-500 bg-red-50 px-2 py-1 rounded-md">Kuota Penuh</span>
                                    @endif
                                </label>
                                
                                @if($sisaSlot > 0)
                                    <input type="file" id="file-upload" name="additional_files[]" multiple accept=".jpg,.jpeg,.png,.pdf,.xlsx,.doc,.docx,.zip,.rar" class="block w-full text-[12px] font-light tracking-wide text-gray-500 border border-gray-100 rounded-2xl cursor-pointer bg-gray-50/50 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:text-[12px] file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 outline-none transition-all" onchange="checkFileCount(this, {{ $sisaSlot }})">
                                    <p id="file-error" class="text-red-500 text-[11px] mt-2 font-medium tracking-wide hidden"></p>
                                @else
                                    <div class="p-4 bg-red-50/50 border border-red-100 rounded-2xl text-[12px] font-medium text-red-600 flex items-center tracking-wide">
                                        <i class="fa-solid fa-lock mr-2.5"></i> Batas maksimal file tercapai (5 file).
                                    </div>
                                @endif

                                @error('additional_files')
                                    <p class="text-red-500 text-[11px] mt-2 font-medium tracking-wide"><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}</p>
                                @enderror
                                @error('additional_files.*')
                                    <p class="text-red-500 text-[11px] mt-2 font-medium tracking-wide"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Maksimal 5MB/file & format harus valid!</p>
                                @enderror
                                
                                @if($existingCount > 0)
                                    <div class="mt-6 pt-5 border-t border-gray-50">
                                        <p class="text-[11px] font-medium text-gray-400 mb-3 uppercase tracking-widest"><i class="fa-regular fa-folder-open mr-1.5"></i> File Tersimpan ({{ $existingCount }}/5)</p>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                            @foreach($order->additional_file as $index => $path)
                                                @php
                                                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                                @endphp
                                                <a href="{{ asset('storage/' . $path) }}" target="_blank" class="group block bg-white border border-gray-100 rounded-2xl overflow-hidden hover:border-blue-300 hover:shadow-md transition-all duration-300">
                                                    @if($isImage)
                                                        <div class="h-20 w-full overflow-hidden bg-gray-50 relative">
                                                            <img src="{{ asset('storage/' . $path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                        </div>
                                                    @else
                                                        <div class="h-20 w-full flex items-center justify-center bg-gray-50 border-b border-gray-50">
                                                            <i class="fa-solid fa-file-invoice text-2xl text-blue-300 group-hover:text-blue-500 transition-colors"></i>
                                                        </div>
                                                    @endif
                                                    <div class="p-2 text-center bg-white">
                                                        <p class="text-[10px] font-medium text-gray-500 truncate tracking-wide">File {{ $index + 1 }}.{{ $ext }}</p>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-6 mt-auto flex flex-col sm:flex-row gap-4 justify-between">
                                <button type="submit" id="btn-submit-lengkapi" class="px-8 py-3.5 bg-blue-600 text-white font-medium rounded-2xl text-[13px] tracking-wide hover:bg-blue-700 transition-all shadow-sm flex items-center justify-center">
                                    <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Update Data
                                </button>
                                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20pesanan%20dengan%20Kode:%20{{ $order->order_code }}%20sudah%20saya%20lengkapi%20datanya." target="_blank" class="px-6 py-3.5 bg-gray-50 text-gray-600 text-[13px] font-medium rounded-2xl tracking-wide hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-100 transition-all flex items-center justify-center border border-gray-100">
                                    <i class="fa-brands fa-whatsapp mr-2 text-lg"></i> Hubungi Admin
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @endif
    </main>

    <script>
        function checkFileCount(input, maxAllowed) {
            const errorText = document.getElementById('file-error');
            const submitBtn = document.getElementById('btn-submit-lengkapi');
            
            if (input.files.length > maxAllowed) {
                errorText.innerHTML = `<i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Hanya bisa menambah ${maxAllowed} file lagi.`;
                errorText.classList.remove('hidden'); 
                submitBtn.disabled = true; 
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed'); 
            } else {
                errorText.classList.add('hidden'); 
                submitBtn.disabled = false; 
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed'); 
            }
        }
    </script>
</body>
</html>
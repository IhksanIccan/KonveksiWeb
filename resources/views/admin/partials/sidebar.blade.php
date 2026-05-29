<aside class="w-64 bg-primary text-white flex flex-col shadow-xl flex-shrink-0 transition-all duration-300">
    
    <div class="h-16 flex items-center px-6 border-b border-white/10">
        <img src="{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'User') . '&background=6E0428&color=fff' }}" 
             alt="{{ Auth::user()->name ?? 'User' }}" 
             class="w-9 h-9 rounded-md object-cover mr-3">

        <span class="text-xl font-bold tracking-wider truncate">Konveksi</span>
    </div>

    <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1">
            
            {{-- ========================================== --}}
            {{-- MENU KHUSUS ADMIN --}}
            {{-- ========================================== --}}
            @if(auth()->user()->email == 'admin@gmail.com')
                
                <li class="px-6 py-2 mt-2 text-[10px] font-bold text-white/40 uppercase tracking-widest">
                    Menu Admin
                </li>

                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 transition-all border-l-4 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border-white text-white font-medium' : 'border-transparent text-white/70 hover:bg-white/5 hover:border-white/50 hover:text-white' }}" title="Memantau aktivitas sistem secara keseluruhan">
                        <i class="fa-solid fa-house w-6 text-center mr-2"></i> Dashboard Admin
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('admin.produk.index') }}" class="flex items-center px-6 py-3 transition-all border-l-4 {{ request()->routeIs('admin.produk.*') ? 'bg-white/10 border-white text-white font-medium' : 'border-transparent text-white/70 hover:bg-white/5 hover:border-white/50 hover:text-white' }}" title="Mengelola data produk">
                        <i class="fa-solid fa-box w-6 text-center mr-2"></i> Manajemen Produk
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('admin.pesanan.index') }}" class="flex items-center px-6 py-3 transition-all border-l-4 {{ request()->routeIs('admin.pesanan.*') ? 'bg-white/10 border-white text-white font-medium' : 'border-transparent text-white/70 hover:bg-white/5 hover:border-white/50 hover:text-white' }}" title="Mengelola data pesanan">
                        <i class="fa-solid fa-cart-shopping w-6 text-center mr-2"></i> Data Pesanan
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center px-6 py-3 transition-all border-l-4 {{ request()->routeIs('admin.pembayaran.*') ? 'bg-white/10 border-white text-white font-medium' : 'border-transparent text-white/70 hover:bg-white/5 hover:border-white/50 hover:text-white' }}" title="Memverifikasi pembayaran">
                        <i class="fa-solid fa-file-invoice-dollar w-6 text-center mr-2"></i> Verifikasi Pembayaran
                    </a>
                </li>

            {{-- ========================================== --}}
            {{-- MENU KHUSUS STAFF PRODUKSI --}}
            {{-- ========================================== --}}
            @elseif(auth()->user()->email == 'staff@gmail.com')

                <li class="px-6 py-2 mt-2 text-[10px] font-bold text-white/40 uppercase tracking-widest">
                    Menu Staff
                </li>

                <li>
                    <a href="{{ route('staff.produksi.index') }}" class="flex items-center px-6 py-3 transition-all border-l-4 {{ request()->routeIs('staff.produksi.*') ? 'bg-white/10 border-white text-white font-medium' : 'border-transparent text-white/70 hover:bg-white/5 hover:border-white/50 hover:text-white' }}" title="Mengelola pesanan yang sedang diproduksi">
                        <i class="fa-solid fa-scissors w-6 text-center mr-2"></i> Antrean Produksi
                    </a>
                </li>

            @endif

        </ul>
    </nav>

    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-2 text-white/70 hover:bg-red-500 hover:text-white rounded transition-colors focus:outline-none">
                <i class="fa-solid fa-right-from-bracket w-6 text-center mr-2"></i> Logout
            </button>
        </form>
    </div>

</aside>
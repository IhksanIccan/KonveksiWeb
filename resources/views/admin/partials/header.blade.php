<header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 z-10">
    <div class="flex items-center space-x-6">
        
        <div>
            @if(request()->routeIs('profile.*'))
                
                @if(auth()->user()->email == 'admin@gmail.com')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors font-medium text-sm border border-gray-200">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
                    </a>
                    
                @elseif(auth()->user()->email == 'staff@gmail.com')
                    <a href="{{ route('staff.produksi.index') }}" class="flex items-center px-4 py-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors font-medium text-sm border border-gray-200">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
                    </a>
                @endif

            @endif
        </div>

        @if(!request()->routeIs('profile.*'))
        <div class="relative hidden sm:block">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" 
                   placeholder="{{ request()->routeIs('admin.produk.*') ? 'Cari nama produk atau SKU...' : 'Cari ID Pesanan...' }}" 
                   class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-64 bg-gray-50 transition-all">
        </div>
        @endif
    </div>
    
    <div class="flex items-center space-x-4">
        @if(!request()->routeIs('profile.*'))
        <button class="sm:hidden relative p-2 text-gray-400 hover:text-primary transition-colors">
            <i class="fa-solid fa-magnifying-glass text-xl"></i>
        </button>
        @endif

        <button class="relative p-2 text-gray-400 hover:text-primary transition-colors">
            <i class="fa-regular fa-bell text-xl"></i>
            <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
        </button>

        <div class="relative group">
            <button class="flex items-center border-l pl-4 ml-2 border-gray-200 focus:outline-none">
                <img src="{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'User') . '&background=6E0428&color=fff' }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-md shadow-sm border border-gray-100 object-cover">
                
                <div class="ml-3 text-left hidden md:block">
                    <p class="text-sm font-semibold text-gray-700 leading-tight">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email == 'admin@gmail.com' ? 'Administrator' : 'Staff Produksi' }}</p>
                </div>
                <i class="fa-solid fa-chevron-down text-gray-400 text-xs ml-3 hidden md:block transition-transform group-hover:rotate-180"></i>
            </button>

            <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 z-50">
                
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">
                    <i class="fa-regular fa-user w-5"></i> Profil Saya
                </a>
                
                <div class="border-t border-gray-100 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors focus:outline-none">
                        <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
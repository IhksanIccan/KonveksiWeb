<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Konveksi Atzilah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6E0428'
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background:
            radial-gradient(circle at top left, rgba(110,4,40,0.08), transparent 30%),
            radial-gradient(circle at bottom right, rgba(110,4,40,0.12), transparent 35%),
            #f8fafc;
        }

        .glass{
            backdrop-filter: blur(18px);
            background: rgba(255,255,255,0.75);
        }

        .floating{
            animation: floating 5s ease-in-out infinite;
        }

        @keyframes floating{
            0%,100%{
                transform: translateY(0px);
            }
            50%{
                transform: translateY(-8px);
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center overflow-hidden px-4 relative">

    <!-- Background Blur -->
    <div class="absolute top-[-100px] left-[-100px] w-[300px] h-[300px] bg-primary/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-100px] right-[-100px] w-[300px] h-[300px] bg-primary/20 rounded-full blur-3xl"></div>

    <!-- Container diperkecil menjadi max-w-4xl dan rounded-[2rem] -->
    <div class="w-full max-w-4xl grid lg:grid-cols-2 rounded-[2rem] overflow-hidden shadow-2xl border border-white/30 glass relative z-10">

        <!-- LEFT SIDE -->
        <div class="hidden lg:flex relative bg-gradient-to-br from-[#2b0a14] via-primary to-[#8b123f] p-10 flex-col justify-between overflow-hidden text-white">

            <!-- Decoration -->
            <div class="absolute -top-16 -right-16 w-56 h-56 bg-white/10 rounded-full"></div>
            <div class="absolute bottom-[-60px] left-[-60px] w-56 h-56 bg-white/5 rounded-full"></div>

            <div class="relative z-10">

                <!-- Logo diperkecil (w-16 h-16) -->
                <div class="floating w-16 h-16 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shadow-lg mb-8 p-3">
                    <img src="{{ asset('image/icon/logo.png') }}"
                         alt="Logo"
                         class="w-full h-full object-contain">
                </div>

                <p class="uppercase tracking-[0.3em] text-[10px] text-white/60 mb-4">
                    Sistem Konveksi Digital
                </p>

                <!-- Ukuran teks diperkecil -->
                <h1 class="text-3xl font-semibold leading-tight mb-4">
                    Konveksi <br> Atzilah
                </h1>

                <p class="text-[13px] text-white/70 leading-relaxed max-w-sm font-light tracking-wide">
                    Kelola pesanan pelanggan, produksi, pembayaran, dan laporan konveksi dengan sistem modern berbasis web.
                </p>

            </div>

            <div class="relative z-10">
                <div class="bg-white/10 border border-white/10 rounded-2xl p-5 backdrop-blur-md">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-star text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[12px] text-white/80 leading-relaxed font-light italic">
                                “Melayani dengan kualitas terbaik dan proses produksi yang profesional.”
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <!-- Padding diperkecil (px-8 py-10) -->
        <div class="bg-white/80 backdrop-blur-xl px-8 sm:px-10 py-10 relative flex flex-col justify-center">

            <!-- Back -->
            <a href="/"
               class="absolute top-5 right-5 w-9 h-9 rounded-full bg-gray-100 hover:bg-primary hover:text-white text-gray-400 transition-all flex items-center justify-center shadow-sm text-sm">
                <i class="fa-solid fa-xmark"></i>
            </a>

            <!-- Mobile Header -->
            <div class="lg:hidden flex items-center gap-4 mb-8">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center p-2 border border-primary/10">
                    <img src="{{ asset('image/icon/logo.png') }}"
                         class="w-full h-full object-contain">
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        Konveksi Atzilah
                    </h2>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-gray-400">
                        Admin Dashboard
                    </p>
                </div>
            </div>

            <!-- Heading -->
            <div class="mb-8">
                <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-medium tracking-widest uppercase mb-4">
                    Welcome Back
                </span>

                <h1 class="text-3xl font-semibold text-gray-800 leading-tight">
                    Login
                </h1>

                <p class="text-gray-400 text-[13px] mt-2 leading-relaxed font-light">
                    Silakan masuk menggunakan akun admin.
                </p>
            </div>

            <!-- Session -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- FORM -->
            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-5">

                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-400 font-medium mb-2">
                        Email Address
                    </label>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>

                        <!-- Input tinggi diperkecil (py-3) -->
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@konveksiatzilah.com"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-100 bg-gray-50/70 text-gray-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-[13px]"
                        >
                    </div>

                    <x-input-error :messages="$errors->get('email')"
                                   class="mt-1.5 text-[11px] text-red-500" />
                </div>

                <!-- PASSWORD -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-gray-400 font-medium">
                            Password
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-[11px] font-medium text-primary hover:text-[#4a021b] transition-colors">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-100 bg-gray-50/70 text-gray-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-[13px]"
                        >
                    </div>

                    <x-input-error :messages="$errors->get('password')"
                                   class="mt-1.5 text-[11px] text-red-500" />
                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="remember"
                               class="w-3.5 h-3.5 rounded border-gray-300 text-primary focus:ring-primary/30">
                        <span class="ml-2.5 text-[12px] text-gray-500 font-light">
                            Ingat saya
                        </span>
                    </label>
                </div>

                <!-- BUTTON -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-gradient-to-r from-primary to-[#8b123f] hover:scale-[1.01] text-white text-[13px] font-medium tracking-wide shadow-lg shadow-primary/20 transition-all duration-300 flex items-center justify-center">
                        Masuk ke Dashboard
                        <i class="fa-solid fa-arrow-right ml-2.5 text-xs"></i>
                    </button>
                </div>

            </form>

            <!-- Bottom -->
            <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                <p class="text-[11px] text-gray-400 tracking-wide">
                    © {{ date('Y') }} Konveksi Atzilah
                </p>
                <div class="flex items-center gap-3 text-gray-300 text-xs">
                    <i class="fa-brands fa-instagram hover:text-primary cursor-pointer transition-colors"></i>
                    <i class="fa-brands fa-whatsapp hover:text-primary cursor-pointer transition-colors"></i>
                    <i class="fa-brands fa-facebook hover:text-primary cursor-pointer transition-colors"></i>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
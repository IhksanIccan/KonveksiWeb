<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Konveksi')</title>
    
    <!-- Tailwind CSS (Ganti dengan Vite jika kamu sudah setup Tailwind di Laravel) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#6E0428',
                        primaryHover: '#8A0532',
                        primaryLight: '#fbebf0',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden text-gray-800">

    <!-- Memanggil komponen Sidebar -->
    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Memanggil komponen Header -->
        @include('admin.partials.header')

        <!-- Area Konten Dinamis yang akan diisi oleh halaman lain -->
        <div class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </div>
        
    </main>

</body>
</html>
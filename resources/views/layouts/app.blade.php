<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestoFeasto - Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-white flex flex-col min-h-screen">

    <nav class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-sm">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="{{ route('beranda') }}" class="flex items-center">
                <span class="text-2xl font-serif font-bold tracking-tighter">
                    <span class="text-[#2D3E50]">Resto</span><span class="text-[#FF6B00]">Feasto</span>
                </span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('beranda') }}" class="text-xs font-bold text-[#4A2C2A] hover:text-orange-600 transition uppercase tracking-[0.2em]">BERANDA</a>
                <a href="/beranda#dashboard-menu" class="text-xs font-bold text-gray-400 hover:text-orange-600 transition uppercase tracking-[0.2em]">MENU NUSANTARA</a>
                <a href="{{ route('reservasi') }}" class="text-xs font-bold text-gray-400 hover:text-orange-600 transition uppercase tracking-[0.2em]">RESERVASI</a>
            </div>

            <div class="flex items-center gap-3">
                @if(!Auth::check())
                    <a href="{{ route('login') }}" class="text-xs font-bold bg-[#4A2C2A] text-white px-5 py-2 rounded hover:bg-black transition uppercase">LOGIN</a>
                    <a href="{{ route('register') }}" class="text-xs font-bold bg-[#4A2C2A] text-white px-5 py-2 rounded hover:bg-black transition uppercase">REGISTER</a>
                @else
                    <div class="flex items-center gap-4 bg-[#FFF5EE] px-4 py-1.5 rounded-full border border-[#FFE4D3]">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-[#FF6B00] rounded-full flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span class="text-sm font-bold text-[#4A2C2A]">Halo, {{ Auth::user()->name }}!</span>
                        </div>
                        
                        <div class="h-5 w-[1px] bg-[#FFDAB9]"></div>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-[#D93025] hover:text-red-700 transition uppercase">KELUAR</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-[#4A2C2A] text-white py-6 mt-10">
        <div class="container mx-auto px-6 text-center">
            <div class="text-[11px] font-medium uppercase tracking-[0.2em] text-gray-200">
                INFORMASI KONTAK | ALAMAT | &copy; 2026 RESTOFEASTO NUSANTARA
            </div>
        </div>
    </footer>

</body>
</html>
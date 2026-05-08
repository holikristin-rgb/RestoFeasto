@extends('layouts.app')

@section('content')
<section class="container mx-auto px-6 mt-8">
    <div class="relative w-full h-[450px] rounded-3xl overflow-hidden shadow-2xl flex items-center justify-center border-b-8 border-orange-600">
        
        <div class="absolute inset-0 bg-[#4A2C2A]"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/batik-fret.png');"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>

        <div class="relative z-10 text-center px-4">
            <span class="inline-block text-[#D4A373] font-medium tracking-[0.3em] uppercase text-xs mb-4 border-b border-[#D4A373] pb-2">
                Warisan Kuliner Autentik
            </span>

            <h1 class="text-5xl md:text-6xl font-serif font-bold text-white leading-tight mb-6">
                Cita Rasa <span class="text-orange-600 italic">Nusantara</span>
            </h1>

            <p class="max-w-xl mx-auto text-gray-300 text-sm md:text-base mb-8 font-light tracking-wide">
                Selamat datang di RestoFeasto. Nikmati kemudahan memesan hidangan favorit Anda langsung dari sini.
            </p>

            @if(!isset($is_logged_in) || !$is_logged_in)
                <a href="/register" class="bg-orange-600 hover:bg-orange-700 text-white px-10 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg inline-block">
                    Lihat Menu
                </a>
            @else
                <a href="#dashboard-menu" class="bg-white text-[#4A2C2A] px-10 py-4 rounded-full font-bold transition transform hover:-translate-y-1 shadow-lg inline-block">
                    Lihat Menu Hari Ini
                </a>
            @endif
        </div>
    </div>
</section>

@if(isset($is_logged_in) && $is_logged_in)
<section id="dashboard-menu" class="container mx-auto px-6 py-10 scroll-mt-20">
    <div class="text-center mb-6">
        <h2 class="text-3xl font-serif font-bold text-[#4A2C2A] uppercase tracking-widest">Dashboard Menu</h2>
        <p class="text-gray-500 mt-1">Pilih menu lezat untuk pesanan Anda</p>
        <div class="h-1 w-20 bg-orange-600 mx-auto mt-4"></div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
    
        <a href="/menu/nasi-goreng" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
            <div class="h-56 bg-gray-200 relative overflow-hidden flex items-center justify-center">
                <span class="text-gray-400 italic">Gambar Nasi Goreng</span>
                <div class="absolute top-4 right-4 bg-orange-600 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">Best Seller</div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-[#4A2C2A] mb-2">Nasi Goreng Rendang</h3>
                <p class="text-gray-500 text-sm mb-4">Perpaduan nasi goreng gurih dengan potongan daging rendang autentik.</p>
                <div class="flex items-center justify-between">
                    <span class="text-xl font-black text-orange-600">Rp 35.000</span>
                    <div class="bg-[#4A2C2A] text-white p-2 rounded-lg group-hover:bg-orange-600 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        <a href="/menu/sate-ayam" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
            <div class="h-56 bg-gray-200 relative overflow-hidden flex items-center justify-center">
                <span class="text-gray-400 italic">Gambar Sate Ayam</span>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-[#4A2C2A] mb-2">Sate Ayam Madura</h3>
                <p class="text-gray-500 text-sm mb-4">10 tusuk sate ayam empuk dengan bumbu kacang kental yang menggoda.</p>
                <div class="flex items-center justify-between">
                    <span class="text-xl font-black text-orange-600">Rp 28.000</span>
                    <div class="bg-[#4A2C2A] text-white p-2 rounded-lg group-hover:bg-orange-600 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        <a href="/menu/es-dawet" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-500 transform hover:-translate-y-2">
            <div class="h-56 bg-gray-200 relative overflow-hidden flex items-center justify-center">
                <span class="text-gray-400 italic">Gambar Es Dawet</span>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-[#4A2C2A] mb-2">Es Dawet Ayu</h3>
                <p class="text-gray-500 text-sm mb-4">Minuman segar dengan santan murni dan gula merah asli pilihan.</p>
                <div class="flex items-center justify-between">
                    <span class="text-xl font-black text-orange-600">Rp 15.000</span>
                    <div class="bg-[#4A2C2A] text-white p-2 rounded-lg group-hover:bg-orange-600 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
            </div>
        </a>

    </div>
</section>
@endif

<style>
    html {
        scroll-behavior: smooth;
    }
    .scroll-mt-20 {
        scroll-margin-top: 5rem;
    }
</style>
@endsection
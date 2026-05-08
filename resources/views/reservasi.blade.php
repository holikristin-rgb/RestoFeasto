@extends('layouts.app')

@section('content')
<section class="container mx-auto px-6 py-12">
    <div class="max-w-3xl mx-auto bg-gray-200 py-4 mb-1 rounded-t-lg shadow-sm">
        <h2 class="text-center text-2xl font-serif font-extrabold text-[#4A2C2A] tracking-widest uppercase">
            Form Reservasi
        </h2>
    </div>

    <div class="max-w-3xl mx-auto bg-[#FDF8F3] border border-gray-200 shadow-xl rounded-b-lg p-8">
        <form action="#" method="POST" class="space-y-8">
            @csrf
            
            <div class="bg-gray-100 p-6 rounded-lg space-y-4 border-l-4 border-orange-600">
                <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                    <label class="font-bold text-[#4A2C2A]">Nama</label>
                    <input type="text" name="nama" class="md:col-span-3 p-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                    <label class="font-bold text-[#4A2C2A]">Tanggal</label>
                    <input type="date" name="tanggal" class="p-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                    <label class="font-bold text-[#4A2C2A]">Jam</label>
                    <input type="time" name="jam" class="p-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 items-center gap-4">
                    <label class="font-bold text-[#4A2C2A]">Jumlah Orang</label>
                    <input type="number" name="jumlah_orang" min="1" class="p-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
            </div>

            <div class="bg-gray-100 p-6 rounded-lg border-l-4 border-[#4A2C2A]">
                <h3 class="text-center font-bold text-[#4A2C2A] mb-4 uppercase tracking-wider">Pilih Meja</h3>
                <div class="flex justify-center gap-6">
                    @foreach(['M1', 'M2', 'M3'] as $meja)
                    <label class="flex flex-col items-center cursor-pointer group">
                        <input type="radio" name="meja" value="{{ $meja }}" class="hidden peer">
                        <div class="w-20 py-3 text-center bg-gray-300 rounded font-bold transition peer-checked:bg-orange-600 peer-checked:text-white group-hover:bg-gray-400">
                            {{ $meja }}
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-100 p-6 rounded-lg border-l-4 border-orange-600">
                <h3 class="text-center font-bold text-[#4A2C2A] mb-6 uppercase tracking-wider">Pilih Menu</h3>
                <div class="space-y-4">
                    @foreach([
                        ['name' => 'Nasi Goreng', 'price' => 35000],
                        ['name' => 'Ayam Bakar', 'price' => 45000],
                        ['name' => 'Minuman', 'price' => 15000]
                    ] as $item)
                    <div class="grid grid-cols-1 md:grid-cols-6 items-center gap-4">
                        <div class="md:col-span-3 flex items-center gap-3">
                            <input type="checkbox" name="menu[]" value="{{ $item['name'] }}" class="w-5 h-5 accent-orange-600">
                            <span class="text-[#4A2C2A] font-medium">{{ $item['name'] }}</span>
                        </div>
                        <div class="md:col-span-1 text-right text-sm text-gray-500 font-bold">Qty</div>
                        <input type="number" name="qty[]" min="0" value="0" class="md:col-span-2 p-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-600 outline-none text-center">
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-gray-200 p-4 rounded-lg flex justify-between items-center px-8 border-b-4 border-orange-600">
                    <span class="font-serif font-bold text-[#4A2C2A] text-xl">Total: Rp</span>
                    <span id="total-display" class="font-serif font-bold text-orange-600 text-2xl tracking-tighter">0</span>
                </div>

                <button type="submit" class="w-full bg-[#4A2C2A] hover:bg-black text-white py-5 rounded-lg font-black uppercase tracking-[0.2em] shadow-lg transition-all transform hover:-translate-y-1 active:scale-95">
                    Booking Sekarang
                </button>
            </div>
        </form>
    </div>
</section>

<style>
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        opacity: 1;
    }
</style>
@endsection
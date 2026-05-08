<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - RestoFeasto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="mb-8">
            <a href="{{ route('beranda') }}" class="text-orange-600 font-semibold hover:underline">← Kembali ke Beranda</a>
            <h1 class="text-3xl font-bold mt-4 text-[#4A2C2A]">Detail Pembayaran</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Sisi Kiri: Daftar Pesanan (Simulasi Keranjang) -->
            <div class="md:col-span-2 space-y-4">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold mb-4">Ringkasan Pesanan</h2>
                    
                    <!-- Item 1 -->
                    <div class="flex justify-between items-center py-4 border-b border-gray-50">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-[10px] text-gray-500 italic">Gambar</div>
                            <div>
                                <h3 class="font-bold">Nasi Goreng Rendang</h3>
                                <p class="text-sm text-gray-500">Qty: 2</p>
                            </div>
                        </div>
                        <p class="font-bold text-orange-600">Rp 70.000</p>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex justify-between items-center py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-[10px] text-gray-500 italic">Gambar</div>
                            <div>
                                <h3 class="font-bold">Es Dawet Ayu</h3>
                                <p class="text-sm text-gray-500">Qty: 2</p>
                            </div>
                        </div>
                        <p class="font-bold text-orange-600">Rp 30.000</p>
                    </div>
                </div>

                <!-- Pilihan Metode Pembayaran -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold mb-4">Metode Pembayaran</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="border-2 border-orange-500 p-4 rounded-xl cursor-pointer flex items-center justify-between">
                            <span class="font-semibold">Transfer Bank</span>
                            <div class="w-4 h-4 bg-orange-500 rounded-full"></div>
                        </label>
                        <label class="border-2 border-gray-100 p-4 rounded-xl cursor-pointer flex items-center justify-between hover:border-orange-200 transition">
                            <span class="font-semibold">E-Wallet (OVO/Gopay)</span>
                            <div class="w-4 h-4 border-2 border-gray-200 rounded-full"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Total & Bayar -->
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 sticky top-8">
                    <h2 class="text-lg font-bold mb-6">Total Tagihan</h2>
                    
                    <div class="space-y-3 mb-6 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span>Rp 100.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Pajak (10%)</span>
                            <span>Rp 10.000</span>
                        </div>
                        <hr class="border-gray-50">
                        <div class="flex justify-between text-lg font-bold text-[#4A2C2A]">
                            <span>Total</span>
                            <span>Rp 110.000</span>
                        </div>
                    </div>

                    <button class="w-full bg-orange-600 text-white py-4 rounded-full font-bold shadow-lg hover:bg-orange-700 transition transform active:scale-95">
                        Bayar Sekarang
                    </button>
                    
                    <p class="text-[10px] text-gray-400 text-center mt-4 uppercase tracking-widest">Secure Checkout</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
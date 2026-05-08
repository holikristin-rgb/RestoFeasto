<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Riwayat Reservasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto px-4 py-10">
        <!-- Header Kasir -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[#4A2C2A]">Panel Kasir RestoFeasto</h1>
                <p class="text-gray-600 text-sm">Riwayat Reservasi & Pesanan Masuk</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-100 transition">
                    Log Out
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-[#4A2C2A] text-white">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold uppercase">ID</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase">Nama Pelanggan</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase">Meja</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase">Pesanan</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase">Total Harga</th>
                        <th class="px-6 py-4 text-sm font-semibold uppercase text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Data 1 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">#RF-001</td>
                        <td class="px-6 py-4 font-medium text-gray-800">Andini Putri</td>
                        <td class="px-6 py-4 text-gray-600">Meja 04 (Indoor)</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Nasi Goreng Rendang (2), Es Dawet (2)</td>
                        <td class="px-6 py-4 font-bold text-orange-600">Rp 100.000</td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Lunas</span>
                        </td>
                    </tr>
                    <!-- Data 2 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">#RF-002</td>
                        <td class="px-6 py-4 font-medium text-gray-800">Budi Santoso</td>
                        <td class="px-6 py-4 text-gray-600">Meja 12 (Outdoor)</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Sate Ayam Madura (3), Jeruk Hangat (3)</td>
                        <td class="px-6 py-4 font-bold text-orange-600">Rp 114.000</td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Menunggu</span>
                        </td>
                    </tr>
                    <!-- Data 3 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">#RF-003</td>
                        <td class="px-6 py-4 font-medium text-gray-800">Citra Lestari</td>
                        <td class="px-6 py-4 text-gray-600">Meja 01 (VIP)</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Nasi Goreng Rendang (1), Es Dawet (1)</td>
                        <td class="px-6 py-4 font-bold text-orange-600">Rp 50.000</td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Diproses</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 text-center text-gray-400 text-xs">
            &copy; 2026 RestoFeasto Nusantara - Sistem Kasir Internal
        </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - RestoFeasto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <div class="container mx-auto px-6 py-12">
        <!-- Header -->
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-[#4A2C2A]">Admin Panel RestoFeasto</h1>
                <p class="text-gray-500">Kelola menu makanan dan minuman nusantara</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('beranda') }}" class="text-gray-500 hover:text-gray-700 font-medium">Lihat Web</a>
                <a href="{{ route('admin.menu.create') }}" class="bg-orange-600 text-white px-6 py-3 rounded-full font-bold hover:bg-orange-700 transition shadow-lg">
                    + Tambah Menu
                </a>
            </div>
        </div>

        <!-- Tabel Menu dengan Data Sesuai Dashboard -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Nama Menu</th>
                        <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Harga</th>
                        <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Data 1 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 font-medium text-gray-900">Nasi Goreng Rendang</td>
                        <td class="px-8 py-5 text-orange-600 font-bold">Rp 35.000</td>
                        <td class="px-8 py-5 text-center">
                            <button class="text-blue-600 hover:text-blue-800 font-semibold mr-4">Edit</button>
                            <button class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                        </td>
                    </tr>
                    <!-- Data 2 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 font-medium text-gray-900">Sate Ayam Madura</td>
                        <td class="px-8 py-5 text-orange-600 font-bold">Rp 28.000</td>
                        <td class="px-8 py-5 text-center">
                            <button class="text-blue-600 hover:text-blue-800 font-semibold mr-4">Edit</button>
                            <button class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                        </td>
                    </tr>
                    <!-- Data 3 -->
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 font-medium text-gray-900">Es Dawet Ayu</td>
                        <td class="px-8 py-5 text-orange-600 font-bold">Rp 15.000</td>
                        <td class="px-8 py-5 text-center">
                            <button class="text-blue-600 hover:text-blue-800 font-semibold mr-4">Edit</button>
                            <button class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tombol Logout (Karena Navbar Dihapus) -->
        <div class="mt-8 text-right">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-red-600 text-sm transition">
                    Keluar dari Admin Panel
                </button>
            </form>
        </div>
    </div>

</body>
</html>
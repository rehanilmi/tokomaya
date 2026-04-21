<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Toko Maya
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 🔢 CARD STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                    <h3 class="text-xl font-bold">Rp 1.200.000</h3>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <h3 class="text-xl font-bold">120</h3>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Stok Menipis</p>
                    <h3 class="text-xl font-bold text-red-500">5 Item</h3>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Transaksi Hari Ini</p>
                    <h3 class="text-xl font-bold">15</h3>
                </div>

            </div>

            <!-- 📊 INFO TAMBAHAN -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Produk Terlaris -->
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold mb-3">Produk Terlaris</h3>

                    <ul class="space-y-2">
                        <li class="flex justify-between border-b pb-1">
                            <span>Baut 10mm</span>
                            <span>50 pcs</span>
                        </li>
                        <li class="flex justify-between border-b pb-1">
                            <span>Baut 12mm</span>
                            <span>30 pcs</span>
                        </li>
                    </ul>
                </div>

                <!-- Aktivitas -->
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold mb-3">Aktivitas Terbaru</h3>

                    <ul class="space-y-2 text-sm text-gray-600">
                        <li>✔ Transaksi berhasil</li>
                        <li>✔ Tambah produk baru</li>
                        <li>✔ Update stok</li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="p-6">

        <h2 class="text-xl font-bold mb-4">Data Produk</h2>

        <!-- ALERT -->
        @if(session('success'))
        <div class="bg-green-500 text-white p-2 mb-2 rounded">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-500 text-white p-2 mb-2 rounded">
            {{ session('error') }}
        </div>
        @endif

        <!-- ACTION -->
        <div class="flex gap-2 mb-4">
            <a href="/products/create" class="bg-blue-500 text-white px-4 py-2 rounded">
                + Tambah Produk
            </a>

            <a href="/products/export" class="bg-indigo-500 text-white px-4 py-2 rounded">
                Export
            </a>

            <a href="/products/template" class="bg-gray-500 text-white px-4 py-2 rounded">
                Template
            </a>
        </div>

        <!-- IMPORT -->
        <form action="/products/import" method="POST" enctype="multipart/form-data" class="mb-4 flex gap-2">
            @csrf

            <input type="file" name="file" class="border p-2">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Import Excel
            </button>
        </form>

        <!-- TABLE -->
        <table class="w-full border">
            <tr class="bg-gray-100">
                <th class="p-2">Kode</th>
                <th class="p-2">Nama</th>
                <th class="p-2">Kategori</th>
                <th class="p-2">Harga</th>
                <th class="p-2">Stok</th>
                <th class="p-2">Aksi</th>
            </tr>

            @foreach($products as $p)
            <tr class="border-t">
                <td class="p-2">{{ $p->code }}</td>
                <td class="p-2">{{ $p->name }}</td>
                <td class="p-2">{{ $p->category->name ?? '-' }}</td>
                <td class="p-2">Rp{{ number_format($p->price) }}</td>
                <td class="p-2">{{ $p->stock }}</td>
                <td class="p-2 flex gap-2">
                    <a href="/products/{{ $p->id }}/edit" class="text-blue-500">Edit</a>

                    <form action="/products/{{ $p->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>

    </div>
</x-app-layout>

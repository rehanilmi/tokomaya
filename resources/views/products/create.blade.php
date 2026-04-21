<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Produk</h2>

        <form action="/products" method="POST">
            @csrf

            <input name="code" placeholder="Kode Barang" class="border p-2 w-full mb-2">

            <input name="name" placeholder="Nama Barang" class="border p-2 w-full mb-2">

            <select name="category_id" class="border p-2 w-full mb-2">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>

            <input name="price" type="number" placeholder="Harga" class="border p-2 w-full mb-2">

            <input name="stock" type="number" placeholder="Stok Awal" class="border p-2 w-full mb-2">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>

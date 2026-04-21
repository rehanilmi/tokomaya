<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Supplier</h2>

        <form action="/suppliers" method="POST">
            @csrf

            <input name="name" placeholder="Nama" class="border p-2 w-full mb-2">
            <input name="phone" placeholder="No HP" class="border p-2 w-full mb-2">
            <textarea name="address" placeholder="Alamat" class="border p-2 w-full mb-2"></textarea>

            <button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>

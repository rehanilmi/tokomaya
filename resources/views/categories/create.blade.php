<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>

        <form action="/categories" method="POST">
            @csrf

            <input name="name" placeholder="Nama kategori" class="border p-2 w-full mb-3">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>

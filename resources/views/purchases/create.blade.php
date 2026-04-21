<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Pembelian</h2>

        <form action="/purchases" method="POST">
            @csrf

            <select name="supplier_id" class="border p-2 w-full mb-3">
                @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>

            <!-- 1 ITEM DULU BIAR SIMPLE -->
            <select name="items[0][product_id]" class="border p-2 w-full mb-2">
                @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>

            <input name="items[0][qty]" type="number" placeholder="Qty" class="border p-2 w-full mb-2">
            <input name="items[0][price]" type="number" placeholder="Harga beli" class="border p-2 w-full mb-2">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>

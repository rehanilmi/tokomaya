<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Pembelian</h2>

        <a href="/purchases/create" class="bg-blue-500 text-white px-4 py-2 rounded">
            + Tambah Pembelian
        </a>

        <table class="w-full mt-4 border">
            <tr class="bg-gray-100">
                <th class="p-2">Supplier</th>
                <th class="p-2">Total</th>
                <th class="p-2">Tanggal</th>
            </tr>

            @foreach($purchases as $p)
            <tr class="border-t">
                <td class="p-2">{{ $p->supplier->name }}</td>
                <td class="p-2">Rp{{ number_format($p->total_price) }}</td>
                <td class="p-2">{{ $p->created_at }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>

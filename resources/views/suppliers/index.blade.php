<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Supplier</h2>

        <a href="/suppliers/create" class="bg-blue-500 text-white px-4 py-2 rounded">
            + Tambah
        </a>

        <table class="w-full mt-4 border">
            <tr class="bg-gray-100">
                <th class="p-2">Nama</th>
                <th class="p-2">No HP</th>
                <th class="p-2">Alamat</th>
                <th class="p-2">Aksi</th>
            </tr>

            @foreach($suppliers as $s)
            <tr class="border-t">
                <td class="p-2">{{ $s->name }}</td>
                <td class="p-2">{{ $s->phone }}</td>
                <td class="p-2">{{ $s->address }}</td>
                <td class="p-2 flex gap-2">
                    <a href="/suppliers/{{ $s->id }}/edit" class="text-blue-500">Edit</a>

                    <form action="/suppliers/{{ $s->id }}" method="POST">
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

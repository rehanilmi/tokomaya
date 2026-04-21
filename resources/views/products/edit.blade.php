<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Edit Produk</h2>

        <form action="/products/{{ $product->id }}" method="POST">
            @csrf
            @method('PUT')

            <input name="code" value="{{ $product->code }}" class="border p-2 w-full mb-2">

            <input name="name" value="{{ $product->name }}" class="border p-2 w-full mb-2">

            <select name="category_id" class="border p-2 w-full mb-2">
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
                @endforeach
            </select>

            <input name="price" type="number" value="{{ $product->price }}" class="border p-2 w-full mb-2">

            <input name="stock" type="number" value="{{ $product->stock }}" class="border p-2 w-full mb-2">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>
    </div>
</x-app-layout>

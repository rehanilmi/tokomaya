<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Edit Supplier</h2>

        <form action="/suppliers/{{ $supplier->id }}" method="POST">
            @csrf
            @method('PUT')

            <input name="name" value="{{ $supplier->name }}" class="border p-2 w-full mb-2">
            <input name="phone" value="{{ $supplier->phone }}" class="border p-2 w-full mb-2">
            <textarea name="address" class="border p-2 w-full mb-2">{{ $supplier->address }}</textarea>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>

<div class="grid grid-cols-3 gap-4 p-6">

    <!-- 🔍 KIRI (SEARCH + PRODUK) -->
    <div class="col-span-2 bg-white p-4 rounded shadow">

        <input type="text"
               wire:model.live="search"
               placeholder="Cari / scan barang..."
               class="w-full border p-3 mb-3 text-lg rounded">

        <!-- RESULT -->
        <div class="max-h-64 overflow-y-auto">
            @foreach($products as $p)
            <div wire:click="addToCart({{ $p->id }})"
                 class="p-3 border-b cursor-pointer hover:bg-gray-100 flex justify-between">
                <span>{{ $p->name }}</span>
                <span>Rp{{ number_format($p->price) }}</span>
            </div>
            @endforeach
        </div>

    </div>

    <!-- 🛒 KANAN (KERANJANG) -->
    <div class="bg-white p-4 rounded shadow flex flex-col">

        <h3 class="font-bold text-lg mb-3">Keranjang</h3>

        <div class="flex-1 overflow-y-auto">

            @foreach($cart as $id => $item)
            <div class="flex justify-between items-center border-b py-2">

                <div>
                    <div>{{ $item['name'] }}</div>
                    <div class="text-sm text-gray-500">
                        Rp{{ number_format($item['price']) }}
                    </div>
                </div>

                <!-- 🔥 QTY CONTROL -->
                <div class="flex items-center gap-2">
                    <button wire:click="decreaseQty({{ $id }})"
                            class="px-2 bg-gray-200">-</button>

                    <span>{{ $item['qty'] }}</span>

                    <button wire:click="increaseQty({{ $id }})"
                            class="px-2 bg-gray-200">+</button>
                </div>

            </div>
            @endforeach

        </div>

        <!-- TOTAL -->
        <div class="border-t pt-3 mt-3">
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span>Rp{{ number_format($total) }}</span>
            </div>

            <input type="number"
                   wire:model.live="paid"
                   placeholder="Uang bayar"
                   class="w-full border p-2 mt-2 rounded">

            <!-- 🔥 KEMBALIAN -->
            <div class="flex justify-between mt-2 font-semibold">
                <span>Kembalian</span>
                <span class="{{ $change < 0 ? 'text-red-500' : 'text-green-600' }}">
                    Rp{{ number_format($change) }}
                </span>
            </div>

            <!-- 🔥 BUTTON -->
            <button wire:click="checkout"
                    class="w-full mt-3 p-3 rounded text-white
                {{ $paid < $total ? 'bg-gray-400' : 'bg-green-500' }}"
                    {{ $paid < $total ? 'disabled' : '' }}>
            Bayar
            </button>
        </div>

    </div>

</div>

<!-- STRUK -->
<script>
    window.addEventListener('open-receipt', event => {
        window.open('/sales/' + event.detail.saleId + '/receipt', '_blank');
    });
</script>

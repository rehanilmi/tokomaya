<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class Kasir extends Component
{
    public $search = '';
    public $products = [];
    public $cart = [];
    public $total = 0;
    public $paid = 0;
    public $change = 0;

    public function updatedPaid()
    {
        $paid = (int) $this->paid; //test
        $total = (int) $this->total;

        $this->change = $paid - $total;
    }

    public function increaseQty($id)
    {
        $this->cart[$id]['qty']++;
        $this->calculateTotal();
        $this->updatedPaid();
    }

    public function decreaseQty($id)
    {
        if ($this->cart[$id]['qty'] > 1) {
            $this->cart[$id]['qty']--;
        } else {
            unset($this->cart[$id]);
        }

        $this->calculateTotal();
        $this->updatedPaid();
    }

    public function updatedSearch()
    {
        if ($this->search == '') {
            $this->products = [];
            return;
        }

        $this->products = Product::where('name','like','%'.$this->search.'%')
            ->orWhere('code','like','%'.$this->search.'%')
            ->limit(10)
            ->get();
    }

    public function addToCart($id)
    {
        $product = Product::find($id);

        if ($product->stock <= 0) return;

        if(isset($this->cart[$id])){
            $this->cart[$id]['qty']++;
        } else {
            $this->cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1
            ];
        }

        $this->calculateTotal();
    }

    public function removeItem($id)
    {
        unset($this->cart[$id]);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = collect($this->cart)
            ->sum(fn($item)=>$item['price']*$item['qty']);
    }

    public function checkout()
    {
        $sale = DB::transaction(function(){

            $sale = Sale::create([
                'invoice_number' => 'INV-'.date('Ymd-His'),
                'total_price' => $this->total,
                'paid_amount' => $this->paid,
                'change_amount' => $this->paid - $this->total,
            ]);

            foreach($this->cart as $id => $item){

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $id,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['qty'] * $item['price'],
                ]);

                // 🔥 KURANGI STOK
                Product::where('id',$id)
                    ->decrement('stock',$item['qty']);
            }

            return $sale; // 🔥 penting!
        });

        $this->reset(['cart','total','paid']);

        // 🔥 sekarang aman
        $this->dispatch('open-receipt', saleId: $sale->id);
    }

    public function render()
    {
        $products = [];

        if ($this->search) {
            $products = Product::where('name', 'like', '%' . $this->search . '%')
                ->orWhere('code', 'like', '%' . $this->search . '%')
                ->limit(10)
                ->get();
        }

        return view('livewire.kasir', [
            'products' => $products
        ]);
    }
}

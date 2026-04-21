<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        return view('purchases.index', [
            'purchases' => Purchase::with('supplier')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('purchases.create', [
            'suppliers' => Supplier::all(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $purchase = Purchase::create([
                'supplier_id' => $request->supplier_id,
                'total_price' => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $subtotal = $item['qty'] * $item['price'];
                $total += $subtotal;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal
                ]);

                // 🔥 TAMBAH STOK
                Product::where('id', $item['product_id'])
                    ->increment('stock', $item['qty']);
            }

            $purchase->update(['total_price' => $total]);
        });

        return redirect('/purchases')->with('success','Pembelian berhasil');
    }
}

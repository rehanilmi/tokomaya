<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Sale;

class SaleController extends Controller
{
    public function receipt(Sale $sale)
    {
        $sale->load('items.product');

        return view('sales.receipt', compact('sale'));
    }
}

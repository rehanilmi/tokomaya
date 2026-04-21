<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Product::with('category')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect('/products')->with('success','Produk ditambahkan');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return redirect('/products')->with('success','Produk diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect('/products')->with('success','Produk dihapus');
    }
}

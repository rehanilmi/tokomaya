<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;
use App\Exports\ProductTemplateExport;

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

// IMPORT
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));

            return back()->with('success', 'Import berhasil');
        } catch (\Exception $e) {
            return back()->with('error', 'Import gagal: '.$e->getMessage());
        }
    }

// EXPORT DATA
    public function export()
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

// DOWNLOAD TEMPLATE
    public function template()
    {
        return Excel::download(new ProductTemplateExport, 'template-products.xlsx');
    }
}

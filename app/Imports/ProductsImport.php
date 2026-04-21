<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductsImport implements ToModel
{
    public function model(array $row)
    {
        // skip header
        if ($row[0] == 'code') return null;

        $category = Category::where('name', $row[2])->first();

        return new Product([
            'code' => $row[0],
            'name' => $row[1],
            'category_id' => $category?->id,
            'price' => $row[3],
            'stock' => $row[4],
        ]);
    }
}

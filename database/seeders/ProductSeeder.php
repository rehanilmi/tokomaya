<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baut = Category::where('name','Baut')->first();
        $mur  = Category::where('name','Mur')->first();

        Product::create([
            'code' => 'BT10',
            'name' => 'Baut 10mm',
            'category_id' => $baut->id,
            'price' => 500,
            'stock' => 100
        ]);

        Product::create([
            'code' => 'BT12',
            'name' => 'Baut 12mm',
            'category_id' => $baut->id,
            'price' => 700,
            'stock' => 80
        ]);

        Product::create([
            'code' => 'MR10',
            'name' => 'Mur 10mm',
            'category_id' => $mur->id,
            'price' => 300,
            'stock' => 150
        ]);
    }
}

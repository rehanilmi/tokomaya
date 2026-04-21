<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'name' => 'PT Baut Jaya',
            'phone' => '08123456789',
            'address' => 'Jakarta'
        ]);

        Supplier::create([
            'name' => 'CV Teknik Makmur',
            'phone' => '08234567890',
            'address' => 'Bandung'
        ]);
    }
}

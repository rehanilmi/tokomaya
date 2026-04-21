<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class ProductTemplateExport implements FromArray
{
    public function array(): array
    {
        return [
            ['code', 'name', 'category', 'price', 'stock'],
            ['BT10', 'Baut 10mm', 'Baut', 500, 100],
        ];
    }
}

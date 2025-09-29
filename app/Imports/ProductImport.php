<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        
        return new Product([
            'name'   => $row['name'] ?? 'Unnamed Product',
            'price'  => $row['price'] ?? 0,
            'stock'  => $row['stock'] ?? 0,
            'type'   => $row['type'] ?? 'General',
            'image'  => $row['image'] ?? null,
        ]);
    }
}


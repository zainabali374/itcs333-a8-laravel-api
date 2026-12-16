<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Keyboard', 'price' => 12.50, 'stock' => 20],
            ['name' => 'Mouse', 'price' => 6.00, 'stock' => 35],
            ['name' => 'Monitor', 'price' => 75.00, 'stock' => 8],
            ['name' => 'USB Cable', 'price' => 1.75, 'stock' => 100],
            ['name' => 'Headset', 'price' => 18.90, 'stock' => 15],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}

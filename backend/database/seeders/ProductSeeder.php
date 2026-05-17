<?php

declare(strict_types=1);


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = DB::table('categories')->pluck('id')->values();

        for ($i = 1; $i <= 50; $i++) {
            DB::table('products')->updateOrInsert(
                ['sku' => sprintf('SKU-%03d', $i)],
                [
                    'id' => (string) Str::uuid(),
                    'category_id' => $categories[($i - 1) % $categories->count()],
                    'name' => "Producto {$i}",
                    'barcode' => sprintf('770000000%04d', $i),
                    'unit_of_measure' => 'unidad',
                    'is_perishable' => $i % 4 === 0,
                    'stock_min' => 5,
                    'stock_max' => 100,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}

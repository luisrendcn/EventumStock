<?php

declare(strict_types=1);


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Abarrotes', 'Bebidas', 'Lacteos', 'Limpieza', 'Congelados'] as $name) {
            DB::table('categories')->updateOrInsert(['name' => $name], ['id' => (string) Str::uuid(), 'description' => "Categoria {$name}", 'is_active' => true, 'created_at' => now()]);
        }
    }
}

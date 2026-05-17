<?php

declare(strict_types=1);


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class LocationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Tienda Principal' => 'TIENDA_PRINCIPAL', 'Sede Norte' => 'SEDE', 'Sede Centro' => 'SEDE', 'Sede Sur' => 'SEDE'] as $name => $type) {
            DB::table('locations')->updateOrInsert(['name' => $name], ['id' => (string) Str::uuid(), 'type' => $type, 'address' => $name, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}

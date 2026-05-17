<?php

declare(strict_types=1);


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class UserSeeder extends Seeder
{
    public function run(): void
    {
        $locations = DB::table('locations')->pluck('id')->values();
        $roles = ['ADMIN_GLOBAL', 'ADMIN_SEDE', 'OPERADOR'];

        for ($i = 1; $i <= 10; $i++) {
            DB::table('users')->updateOrInsert(
                ['email' => "usuario{$i}@inventario.local"],
                [
                    'id' => (string) Str::uuid(),
                    'location_id' => $locations[($i - 1) % $locations->count()],
                    'name' => "Usuario {$i}",
                    'password_hash' => Hash::make('password'),
                    'role' => $roles[$i === 1 ? 0 : (($i % 2) + 1)],
                    'is_active' => true,
                    'failed_logins' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}

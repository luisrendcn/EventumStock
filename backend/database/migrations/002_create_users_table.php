<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('location_id');
            $table->string('name', 150);
            $table->string('email', 200)->unique();
            $table->string('password_hash');
            $table->string('role', 30);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('last_login')->nullable();
            $table->integer('failed_logins')->default(0);
            $table->timestampsTz();
            $table->foreign('location_id')->references('id')->on('locations');
            $table->check("role in ('ADMIN_GLOBAL', 'ADMIN_SEDE', 'OPERADOR')");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

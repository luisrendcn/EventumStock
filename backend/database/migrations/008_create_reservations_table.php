<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->uuid('user_id');
            $table->integer('quantity');
            $table->timestampTz('expires_at');
            $table->string('status', 20)->default('ACTIVE');
            $table->timestampTz('created_at')->useCurrent();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->foreign('user_id')->references('id')->on('users');
            $table->check('quantity > 0');
            $table->check("status in ('ACTIVE', 'EXPIRED', 'CONSUMED')");
        });
        DB::statement("CREATE INDEX idx_reservations_expires ON reservations(expires_at) WHERE status = 'ACTIVE'");
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

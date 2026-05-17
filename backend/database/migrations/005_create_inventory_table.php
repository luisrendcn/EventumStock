<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->integer('qty_available')->default(0);
            $table->integer('qty_reserved')->default(0);
            $table->timestampTz('updated_at')->useCurrent();
            $table->unique(['product_id', 'location_id']);
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->check('qty_available >= 0');
            $table->check('qty_reserved >= 0');
        });
        Schema::table('inventory', fn (Blueprint $table) => $table->index(['product_id', 'location_id'], 'idx_inventory_product_location'));
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};

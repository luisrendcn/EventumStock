<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->uuid('user_id');
            $table->uuid('batch_id')->nullable();
            $table->string('type', 20);
            $table->integer('quantity');
            $table->text('reason')->nullable();
            $table->uuid('transfer_ref')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->foreign('user_id')->references('id')->on('users');
            $table->check("type in ('IN', 'OUT', 'ADJUST_IN', 'ADJUST_OUT', 'TRANSFER_IN', 'TRANSFER_OUT', 'RESERVATION_IN', 'RESERVATION_OUT')");
            $table->check('quantity > 0');
        });
        Schema::table('stock_movements', function (Blueprint $table): void {
            $table->index(['product_id', 'created_at'], 'idx_movements_product');
            $table->index(['location_id', 'created_at'], 'idx_movements_location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

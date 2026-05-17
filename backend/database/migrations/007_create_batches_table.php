<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->integer('quantity');
            $table->date('expiration_date');
            $table->date('entry_date')->default(DB::raw('CURRENT_DATE'));
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->check('quantity >= 0');
            $table->check('discount_pct between 0 and 100');
        });
        Schema::table('batches', fn (Blueprint $table) => $table->index(['expiration_date', 'location_id'], 'idx_batches_expiration'));
        Schema::table('stock_movements', fn (Blueprint $table) => $table->foreign('batch_id')->references('id')->on('batches'));
    }

    public function down(): void
    {
        Schema::table('stock_movements', fn (Blueprint $table) => $table->dropForeign(['batch_id']));
        Schema::dropIfExists('batches');
    }
};

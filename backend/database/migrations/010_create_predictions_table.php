<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->decimal('avg_daily_consumption', 10, 2)->nullable();
            $table->integer('days_until_stockout')->nullable();
            $table->boolean('is_reliable')->default(false);
            $table->timestampTz('calculated_at')->useCurrent();
            $table->unique(['product_id', 'location_id']);
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
        });
        Schema::table('predictions', fn (Blueprint $table) => $table->index(['location_id', 'days_until_stockout'], 'idx_predictions_location'));
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('category_id');
            $table->string('sku', 50)->unique();
            $table->string('name', 200);
            $table->string('barcode', 100)->nullable()->unique();
            $table->string('unit_of_measure', 30);
            $table->boolean('is_perishable')->default(false);
            $table->integer('stock_min')->default(0);
            $table->integer('stock_max');
            $table->text('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->foreign('category_id')->references('id')->on('categories');
            $table->check('stock_min >= 0');
            $table->check('stock_max >= stock_min');
        });
        DB::statement('CREATE INDEX idx_products_barcode ON products(barcode) WHERE barcode IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

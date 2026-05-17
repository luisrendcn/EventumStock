<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('product_id');
            $table->uuid('location_id');
            $table->string('type', 30);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->check("type in ('LOW_STOCK', 'STOCKOUT', 'EXPIRING', 'EXPIRED', 'RISK')");
        });
        DB::statement('CREATE INDEX idx_notifications_unread ON notifications(location_id, is_read) WHERE is_read = FALSE');
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

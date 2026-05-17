<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table): void {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->uuid('user_id')->nullable();
            $table->string('entity', 50);
            $table->uuid('entity_id');
            $table->string('action', 20);
            $table->jsonb('changes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->foreign('user_id')->references('id')->on('users');
            $table->check("action in ('CREATE', 'UPDATE', 'DEACTIVATE', 'LOGIN_FAIL')");
        });
        Schema::table('audit_log', function (Blueprint $table): void {
            $table->index(['entity', 'entity_id', 'created_at'], 'idx_audit_entity');
            $table->index(['user_id', 'created_at'], 'idx_audit_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenant_invitations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->string('email');
            $table->uuid('role_id');
            $table->foreign('role_id')->references('id')->on('roles')->restrictOnDelete();
            $table->uuid('invited_by_user_id')->nullable();
            $table->foreign('invited_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->string('status', 16)->default('pending');
            $table->timestampTz('expires_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('revoked_at')->nullable();
            $table->timestampsTz();
        });

        DB::statement('ALTER TABLE tenant_invitations ALTER COLUMN email TYPE citext');

        DB::statement(
            "CREATE UNIQUE INDEX tenant_invitations_pending_unique ON tenant_invitations (tenant_id, email) WHERE status = 'pending'"
        );

        DB::statement(
            "ALTER TABLE tenant_invitations ADD CONSTRAINT tenant_invitations_status_check CHECK (status IN ('pending', 'accepted', 'revoked', 'expired'))"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_invitations');
    }
};

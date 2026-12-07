<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sso_token_families', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('session_id')->index();
            $table->string('client_id')->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('dpop_jkt', 128)->nullable();
            $table->string('current_refresh_hash', 128)->unique();
            $table->string('previous_refresh_hash', 128)->nullable()->index();
            $table->unsignedInteger('generation')->default(1);
            $table->timestamp('expires_at');
            $table->timestamp('compromised_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sso_token_families');
    }
};

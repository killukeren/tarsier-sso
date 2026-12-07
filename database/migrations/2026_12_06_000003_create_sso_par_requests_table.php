<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sso_par_requests', function (Blueprint $table) {
            $table->string('request_uri')->primary();
            $table->string('client_id')->index();
            $table->string('redirect_uri');
            $table->string('scope')->default('openid profile');
            $table->string('state')->nullable();
            $table->string('code_challenge', 128);
            $table->string('code_challenge_method', 16)->default('S256');
            $table->string('dpop_jkt', 128)->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sso_par_requests');
    }
};

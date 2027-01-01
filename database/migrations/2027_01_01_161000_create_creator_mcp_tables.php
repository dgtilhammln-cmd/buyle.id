<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creator_mcp_oauth_clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_id', 80)->unique();
            $table->string('client_name', 120);
            $table->json('redirect_uris');
            $table->boolean('is_public')->default(true);
            $table->string('client_secret_hash', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('creator_mcp_auth_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('client_id', 80)->index();
            $table->string('code_hash', 64)->unique();
            $table->string('redirect_uri', 500);
            $table->string('scope', 255)->default('creator:read creator:products creator:analytics creator:settings');
            $table->string('code_challenge', 255)->nullable();
            $table->string('code_challenge_method', 16)->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('creator_mcp_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('client_id', 80)->nullable()->index();
            $table->string('name', 120)->default('AI Connector');
            $table->string('token_hash', 64)->unique();
            $table->string('refresh_token_hash', 64)->nullable()->unique();
            $table->json('scopes')->nullable();
            $table->unsignedInteger('tool_calls_count')->default(0);
            $table->timestamp('last_used_at')->nullable();
            $table->string('last_ip', 45)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'revoked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creator_mcp_tokens');
        Schema::dropIfExists('creator_mcp_auth_codes');
        Schema::dropIfExists('creator_mcp_oauth_clients');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'external_file_shares',
            function (Blueprint $table) {
                $table->id();

                $table
                    ->foreignId('file_share_id')
                    ->constrained('file_shares')
                    ->cascadeOnDelete();

                $table
                    ->foreignId('created_by')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string(
                    'share_key_hash'
                );

                $table->timestamp(
                    'expires_at'
                );

                $table->timestamp(
                    'last_verified_at'
                )->nullable();

                $table->timestamp(
                    'revoked_at'
                )->nullable();

                $table->timestamps();

                $table->index([
                    'file_share_id',
                    'expires_at',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'external_file_shares'
        );
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_activity_logs')) {
            return;
        }

        Schema::create('user_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('event_type', 80);
            $table->foreignId('file_id')
                ->nullable()
                ->constrained('employee_files')
                ->nullOnDelete();
            $table->string('classification', 32)->nullable();
            $table->string('ip_address', 64)->nullable();
            $table->string('device', 1000)->nullable();
            $table->unsignedBigInteger('bytes')->default(0);
            $table->boolean('is_new_ip')->default(false);
            $table->boolean('is_new_device')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'event_type', 'created_at']);
            $table->index(['user_id', 'classification', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_activity_logs');
    }
};

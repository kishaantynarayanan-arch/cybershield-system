<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('behavior_predictions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('file_id')
                ->nullable()
                ->constrained('employee_files')
                ->nullOnDelete();

            $table->string('prediction', 20); // Normal / Suspicious

            $table->string('risk_level', 20)->nullable(); // Low / Medium / High

            $table->decimal('risk_score', 6, 2)->default(0);

            $table->decimal('confidence', 6, 2)->nullable();

            $table->json('class_probabilities')->nullable();

            $table->json('top_behavior_signals')->nullable();

            $table->string('model_version', 100)->nullable();

            $table->json('features')->nullable();

            $table->timestamp('predicted_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['prediction', 'created_at']);
            $table->index(['risk_level', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('behavior_predictions');
    }
};
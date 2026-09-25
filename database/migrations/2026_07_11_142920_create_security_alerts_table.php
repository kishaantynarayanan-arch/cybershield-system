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
        Schema::create('security_alerts', function (Blueprint $table) {

            $table->id();

            // Employee who triggered the alert
            $table->foreignId('employee_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // File that triggered the AI alert
            $table->foreignId('file_id')
                  ->nullable()
                  ->constrained('employee_files')
                  ->nullOnDelete();

            // IP address tracking for security activity graph
            $table->string('previous_ip')->nullable();
            $table->string('ip_address')->nullable();

            // Device used by employee
            $table->string('device')->nullable();

            // Type of alert
            $table->string('alert_type');

            // AI description of the security finding
            $table->text('description');

            // AI risk classification
            $table->enum('sensitivity_level', [
                'Low',
                'Medium',
                'High',
                'Critical'
            ]);

            // AI risk score
            $table->decimal('sensitivity_score', 5, 2)
                  ->default(0);

            // Alert status
            $table->enum('status', [
                'New',
                'Resolved'
            ])->default('New');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_alerts');
    }
};
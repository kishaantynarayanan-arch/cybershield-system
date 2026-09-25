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
    Schema::create('access_requests', function (Blueprint $table) {

        $table->id();

        // Employee requesting access
        $table->foreignId('employee_id')
              ->constrained('users')
              ->onDelete('cascade');

        // Requested file
        $table->foreignId('file_id')
              ->constrained('employee_files')
              ->onDelete('cascade');

        // Reason for requesting access
        $table->text('reason')->nullable();

        // Request Status
        $table->enum('status', [
            'Pending',
            'Approved',
            'Rejected'
        ])->default('Pending');

        // Security Officer who reviewed
        $table->foreignId('reviewed_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        // Review information
        $table->timestamp('requested_at')->nullable();
        $table->timestamp('reviewed_at')->nullable();

        $table->text('remarks')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_requests');
    }
};

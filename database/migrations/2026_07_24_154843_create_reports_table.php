<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {

            $table->id();

            $table->foreignId('employee_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('security_alert_id')
                  ->nullable()
                  ->constrained('security_alerts')
                  ->nullOnDelete();

            $table->integer('sensitivity_score');

            $table->string('sensitivity_level');

            $table->text('remarks');

            $table->string('result');

            $table->string('action_taken')->nullable();

            $table->enum('status', [
                'Submitted',
                'Reviewed'
            ])->default('Submitted');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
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
        Schema::table('security_alerts', function (Blueprint $table) {

            // Uploaded file that triggered the alert
            $table->foreignId('file_id')
                  ->nullable()
                  ->constrained('employee_files')
                  ->nullOnDelete();

            // AI Risk Score
            $table->decimal('sensitivity_score', 5, 2)
                  ->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('security_alerts', function (Blueprint $table) {

            $table->dropForeign(['file_id']);

            $table->dropColumn([
                'file_id',
                'sensitivity_score'
            ]);

        });
    }
};
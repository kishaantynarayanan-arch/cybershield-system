<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_files', function (Blueprint $table) {

            $table->enum('approval_status', [
                'Pending',
                'Approved',
                'Rejected'
            ])
            ->default('Pending')
            ->after('is_encrypted');

            $table->decimal('sensitivity_score', 5, 2)
                ->default(0)
                ->after('approval_status');

            $table->enum('sensitivity_level', [
                'Low',
                'Medium',
                'High'
            ])
            ->default('Low')
            ->after('sensitivity_score');

            $table->text('ai_description')
                ->nullable()
                ->after('sensitivity_level');

            $table->text('ai_recommendation')
                ->nullable()
                ->after('ai_description');
        });
    }

    public function down(): void
    {
        Schema::table('employee_files', function (Blueprint $table) {

            $table->dropColumn([
                'approval_status',
                'sensitivity_score',
                'sensitivity_level',
                'ai_description',
                'ai_recommendation'
            ]);

        });
    }
};
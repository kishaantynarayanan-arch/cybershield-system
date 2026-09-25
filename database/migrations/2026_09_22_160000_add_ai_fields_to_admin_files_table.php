<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_files')) {
            return;
        }

        Schema::table('admin_files', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_files', 'sensitivity_score')) {
                $table->decimal('sensitivity_score', 5, 2)
                    ->nullable()
                    ->after('is_encrypted');
            }

            if (!Schema::hasColumn('admin_files', 'sensitivity_level')) {
                $table->string('sensitivity_level', 20)
                    ->nullable()
                    ->after('sensitivity_score');
            }

            if (!Schema::hasColumn('admin_files', 'ai_description')) {
                $table->text('ai_description')
                    ->nullable()
                    ->after('sensitivity_level');
            }

            if (!Schema::hasColumn('admin_files', 'ai_recommendation')) {
                $table->text('ai_recommendation')
                    ->nullable()
                    ->after('ai_description');
            }

            if (!Schema::hasColumn('admin_files', 'classification_confidence')) {
                $table->decimal('classification_confidence', 5, 2)
                    ->nullable()
                    ->after('ai_recommendation');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('admin_files')) {
            return;
        }

        $columns = [];

        foreach ([
            'sensitivity_score',
            'sensitivity_level',
            'ai_description',
            'ai_recommendation',
            'classification_confidence',
        ] as $column) {
            if (Schema::hasColumn('admin_files', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table('admin_files', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};

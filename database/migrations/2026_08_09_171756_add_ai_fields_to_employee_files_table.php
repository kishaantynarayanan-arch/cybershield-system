<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee_files')) {
            return;
        }

        if (!Schema::hasColumn('employee_files', 'sensitivity_score')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->decimal('sensitivity_score', 5, 2)
                    ->default(0)
                    ->after('approval_status');

            });
        }

        if (!Schema::hasColumn('employee_files', 'sensitivity_level')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->string('sensitivity_level')
                    ->nullable()
                    ->after('sensitivity_score');

            });
        }

        if (!Schema::hasColumn('employee_files', 'ai_description')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->text('ai_description')
                    ->nullable()
                    ->after('sensitivity_level');

            });
        }

        if (!Schema::hasColumn('employee_files', 'ai_recommendation')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->text('ai_recommendation')
                    ->nullable()
                    ->after('ai_description');

            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('employee_files')) {
            return;
        }

        $columns = [];

        foreach ([
            'sensitivity_score',
            'sensitivity_level',
            'ai_description',
            'ai_recommendation'
        ] as $column) {

            if (Schema::hasColumn('employee_files', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {

            Schema::table('employee_files', function (Blueprint $table) use ($columns) {

                $table->dropColumn($columns);

            });
        }
    }
};
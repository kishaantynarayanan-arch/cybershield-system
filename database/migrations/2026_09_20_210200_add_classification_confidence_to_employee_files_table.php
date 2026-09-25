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

        if (!Schema::hasColumn('employee_files', 'classification_confidence')) {
            Schema::table('employee_files', function (Blueprint $table) {
                $table->decimal('classification_confidence', 5, 2)
                    ->nullable()
                    ->after('classification');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('employee_files') &&
            Schema::hasColumn('employee_files', 'classification_confidence')
        ) {
            Schema::table('employee_files', function (Blueprint $table) {
                $table->dropColumn('classification_confidence');
            });
        }
    }
};

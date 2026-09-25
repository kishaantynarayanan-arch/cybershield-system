<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('security_alerts', function (Blueprint $table) {
            if (!Schema::hasColumn('security_alerts', 'sensitivity_level')) {
                $table->enum('sensitivity_level', [
                    'Low',
                    'Medium',
                    'High'
                ])->default('Low')->after('description');
            }

            if (!Schema::hasColumn('security_alerts', 'sensitivity_score')) {
                $table->decimal('sensitivity_score', 5, 2)
                    ->default(0)
                    ->after('sensitivity_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('security_alerts', function (Blueprint $table) {
            if (Schema::hasColumn('security_alerts', 'sensitivity_score')) {
                $table->dropColumn('sensitivity_score');
            }

            if (Schema::hasColumn('security_alerts', 'sensitivity_level')) {
                $table->dropColumn('sensitivity_level');
            }
        });
    }
};
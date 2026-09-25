<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_files', function (Blueprint $table) {

            $table->string('file_type')->nullable()->after('file_path');

            $table->enum('classification', [
                'public',
                'internal',
                'confidential'
            ])->default('internal')->after('file_type');

            $table->boolean('is_encrypted')
                  ->default(false)
                  ->after('classification');

        });
    }

    public function down(): void
    {
        Schema::table('employee_files', function (Blueprint $table) {

            $table->dropColumn([
                'file_type',
                'classification',
                'is_encrypted'
            ]);

        });
    }
};
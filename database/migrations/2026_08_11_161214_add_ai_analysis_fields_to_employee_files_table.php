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

        /*
        |--------------------------------------------------------------------------
        | File Type
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'file_type')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->string('file_type')
                    ->nullable()
                    ->after('file_path');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Classification
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'classification')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->string('classification')
                    ->default('confidential')
                    ->after('file_type');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Encryption
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'is_encrypted')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->boolean('is_encrypted')
                    ->default(false)
                    ->after('classification');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Approval Status
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'approval_status')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->string('approval_status')
                    ->default('Pending')
                    ->after('is_encrypted');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Risk Score
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'sensitivity_score')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->decimal('sensitivity_score', 5, 2)
                    ->default(0)
                    ->after('approval_status');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Risk Level
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'sensitivity_level')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->string('sensitivity_level')
                    ->default('Low')
                    ->after('sensitivity_score');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | AI Description
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'ai_description')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->text('ai_description')
                    ->nullable()
                    ->after('sensitivity_level');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | AI Recommendation
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'ai_recommendation')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->text('ai_recommendation')
                    ->nullable()
                    ->after('ai_description');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Soft Deletes
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('employee_files', 'deleted_at')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->softDeletes();

            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('employee_files')) {
            return;
        }

        if (Schema::hasColumn('employee_files', 'deleted_at')) {

            Schema::table('employee_files', function (Blueprint $table) {

                $table->dropSoftDeletes();

            });
        }

        /*
        | We intentionally do not remove the other columns here because
        | they may already belong to earlier migrations.
        */
    }
};
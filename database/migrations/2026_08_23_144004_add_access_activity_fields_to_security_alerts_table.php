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
        if (!Schema::hasTable('security_alerts')) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Previous IP
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('security_alerts', 'previous_ip')) {

            Schema::table('security_alerts', function (Blueprint $table) {

                $table->string('previous_ip')
                    ->nullable()
                    ->after('employee_id');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Current / New IP
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('security_alerts', 'ip_address')) {

            Schema::table('security_alerts', function (Blueprint $table) {

                $table->string('ip_address')
                    ->nullable()
                    ->after('previous_ip');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Device / Browser
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('security_alerts', 'device')) {

            Schema::table('security_alerts', function (Blueprint $table) {

                $table->string('device')
                    ->nullable()
                    ->after('ip_address');

            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('security_alerts')) {
            return;
        }

        $columns = [];

        if (Schema::hasColumn('security_alerts', 'previous_ip')) {
            $columns[] = 'previous_ip';
        }

        if (Schema::hasColumn('security_alerts', 'ip_address')) {
            $columns[] = 'ip_address';
        }

        if (Schema::hasColumn('security_alerts', 'device')) {
            $columns[] = 'device';
        }

        if (!empty($columns)) {

            Schema::table('security_alerts', function (Blueprint $table) use ($columns) {

                $table->dropColumn($columns);

            });
        }
    }
};
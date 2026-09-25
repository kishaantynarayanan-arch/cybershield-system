<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('file_shares', function (Blueprint $table) {

            $table->dateTime('start_date')
                ->nullable()
                ->after('permission');

        });
    }

    public function down(): void
    {
        Schema::table('file_shares', function (Blueprint $table) {

            $table->dropColumn('start_date');

        });
    }
};
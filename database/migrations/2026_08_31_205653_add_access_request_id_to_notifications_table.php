<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {

            $table->foreignId('access_request_id')
                ->nullable()
                ->after('file_id')
                ->constrained('access_requests')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {

            $table->dropForeign([
                'access_request_id'
            ]);

            $table->dropColumn('access_request_id');

        });
    }
};
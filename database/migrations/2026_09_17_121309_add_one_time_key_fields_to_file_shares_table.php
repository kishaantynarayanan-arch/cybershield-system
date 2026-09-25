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
        Schema::table('file_shares', function (Blueprint $table) {

            $table->string('one_time_key_hash')
                ->nullable()
                ->after('status');

            $table->timestamp('key_attempted_at')
                ->nullable()
                ->after('one_time_key_hash');

            $table->timestamp('key_used_at')
                ->nullable()
                ->after('key_attempted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('file_shares', function (Blueprint $table) {

            $table->dropColumn([
                'one_time_key_hash',
                'key_attempted_at',
                'key_used_at',
            ]);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('file_shares')) {
            return;
        }

        Schema::table('file_shares', function (Blueprint $table) {
            if (!Schema::hasColumn('file_shares', 'key_attempt_count')) {
                $table->unsignedTinyInteger('key_attempt_count')
                    ->default(0)
                    ->after('key_attempted_at');
            }

            if (!Schema::hasColumn('file_shares', 'key_locked_at')) {
                $table->timestamp('key_locked_at')
                    ->nullable()
                    ->after('key_attempt_count');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('file_shares')) {
            return;
        }

        Schema::table('file_shares', function (Blueprint $table) {
            if (Schema::hasColumn('file_shares', 'key_locked_at')) {
                $table->dropColumn('key_locked_at');
            }

            if (Schema::hasColumn('file_shares', 'key_attempt_count')) {
                $table->dropColumn('key_attempt_count');
            }
        });
    }
};

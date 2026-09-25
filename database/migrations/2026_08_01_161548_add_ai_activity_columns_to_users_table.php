<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->integer('failed_login')->default(0);
            $table->integer('login_count')->default(0);
            $table->integer('upload_count')->default(0);
            $table->integer('download_count')->default(0);
            $table->integer('delete_count')->default(0);
            $table->integer('access_restricted_file')->default(0);
            $table->boolean('unusual_ip')->default(false);

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'failed_login',
                'login_count',
                'upload_count',
                'download_count',
                'delete_count',
                'access_restricted_file',
                'unusual_ip',
            ]);

        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('file_shares', function (Blueprint $table) {

            $table->id();


            // File being shared
            $table->foreignId('file_id')
                  ->constrained('employee_files')
                  ->onDelete('cascade');


            // Person who owns the file
            $table->foreignId('owner_id')
                  ->constrained('users')
                  ->onDelete('cascade');


            // Person receiving access
            $table->foreignId('shared_user_id')
                  ->constrained('users')
                  ->onDelete('cascade');


            // Permission level
            $table->enum('permission', [
                'view',
                'download'
            ])->default('view');


            // Date and time when access opens
            $table->dateTime('start_date')
                  ->nullable();


            // Date and time when access closes
            $table->dateTime('expiry_date')
                  ->nullable();


            // Reason for sharing
            $table->text('reason')
                  ->nullable();


            // Sharing status
            $table->enum('status', [
                'active',
                'expired',
                'revoked'
            ])->default('active');


            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('file_shares');
    }

};
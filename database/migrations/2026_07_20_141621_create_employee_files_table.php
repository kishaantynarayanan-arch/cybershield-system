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
        if (!Schema::hasTable('employee_files')) {

            Schema::create('employee_files', function (Blueprint $table) {

                $table->id();

                $table->foreignId('user_id')
                    ->constrained()
                    ->onDelete('cascade');

                $table->string('file_name');

                $table->string('file_path');

                $table->string('file_type');

                $table->enum('classification', [
                    'public',
                    'internal',
                    'confidential'
                ])->default('internal');

                $table->boolean('is_encrypted')
                    ->default(false);

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_files');
    }
};
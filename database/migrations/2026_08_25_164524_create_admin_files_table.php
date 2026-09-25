<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | RUN MIGRATIONS
    |--------------------------------------------------------------------------
    */

    public function up(): void
    {
        Schema::create('admin_files', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | ADMIN
            |--------------------------------------------------------------------------
            */

            $table->foreignId('admin_id')
                ->constrained('users')
                ->onDelete('cascade');


            /*
            |--------------------------------------------------------------------------
            | FILE INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('file_name');

            $table->string('file_path');

            $table->string('file_type')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | AI CLASSIFICATION
            |--------------------------------------------------------------------------
            |
            | Public
            | Internal
            | Confidential
            |
            */

            $table->string('classification')
                ->default('confidential');


            /*
            |--------------------------------------------------------------------------
            | ENCRYPTION
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_encrypted')
                ->default(false);


            /*
            |--------------------------------------------------------------------------
            | AI RISK INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->decimal(
                'sensitivity_score',
                8,
                2
            )->default(0);


            $table->string('sensitivity_level')
                ->default('Low');


            /*
            |--------------------------------------------------------------------------
            | AI DESCRIPTION
            |--------------------------------------------------------------------------
            */

            $table->text('ai_description')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | AI RECOMMENDATION
            |--------------------------------------------------------------------------
            */

            $table->text('ai_recommendation')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | AI CLASSIFICATION CONFIDENCE
            |--------------------------------------------------------------------------
            */

            $table->decimal(
                'classification_confidence',
                8,
                2
            )->default(0);


            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();
        });
    }


    /*
    |--------------------------------------------------------------------------
    | ROLLBACK MIGRATIONS
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        Schema::dropIfExists(
            'admin_files'
        );
    }
};
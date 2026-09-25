<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_settings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->boolean('employee_notification')->default(true);

            $table->boolean('security_alert_notification')->default(true);

            $table->boolean('approval_notification')->default(true);

            $table->integer('auto_logout')->default(30);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_settings');
    }
};

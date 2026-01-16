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
        Schema::create('fingerprint_devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_name');
            $table->string('serial_number')->unique();
            $table->string('ip_address');
            $table->integer('port')->default(80);
            $table->string('model')->default('X-1200');
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->text('api_endpoint')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fingerprint_devices');
    }
};

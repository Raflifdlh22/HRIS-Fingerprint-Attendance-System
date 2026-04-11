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
        Schema::create('shift_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Morning, Afternoon, Night, etc.
            $table->string('code')->unique(); // MORN, AFT, NIGHT
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('break_hours', 3, 1)->default(1);
            $table->decimal('work_hours', 4, 2);
            $table->enum('type', ['regular', 'flexible', 'split'])->default('regular');
            $table->text('description')->nullable();
            $table->json('settings')->nullable(); // For flexible settings
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_types');
    }
};

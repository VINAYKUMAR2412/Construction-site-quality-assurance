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
        Schema::create('construction_updates', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->date('report_date');
            $table->string('weather')->nullable(); // Sunny, Cloudy, Rainy, Stormy
            $table->integer('temperature')->nullable(); // °C
            $table->text('work_completed');
            $table->integer('progress_percentage')->default(0); // 0-100
            $table->integer('workers_count')->default(0);
            $table->text('equipment_used')->nullable();
            $table->text('materials_used')->nullable();
            $table->text('issues')->nullable();
            $table->integer('safety_incidents')->default(0);
            $table->string('supervisor_name');
            $table->enum('status', ['on_track', 'delayed', 'ahead', 'halted'])->default('on_track');
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('construction_updates');
    }
};

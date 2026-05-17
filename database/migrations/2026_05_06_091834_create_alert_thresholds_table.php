<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alert_thresholds', function (Blueprint $table) {
            $table->id();
            $table->string('device_type');          // heart_rate, blood_pressure, glucose, spo2, temperature
            $table->string('unit');                 // bpm, mmHg, mg/dL, %, °C
            $table->float('normal_min')->nullable();
            $table->float('normal_max')->nullable();
            $table->float('warning_min')->nullable();
            $table->float('warning_max')->nullable();
            $table->float('critical_min')->nullable();
            $table->float('critical_max')->nullable();
            $table->string('severity')->default('warning'); // warning, critical
            $table->string('combination_rule')->nullable(); // e.g. "high_bp+high_hr=emergency"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_thresholds');
    }
};

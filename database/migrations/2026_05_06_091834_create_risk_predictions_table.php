<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->string('risk_type');              // heart_disease, diabetes, hypertension, respiratory
            $table->string('risk_level');             // low, medium, high, critical
            $table->float('risk_score');              // 0-100
            $table->json('contributing_factors');     // array of factor strings
            $table->json('vital_snapshot');           // the vitals used for prediction
            $table->text('recommendation');
            $table->boolean('is_acknowledged')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_predictions');
    }
};

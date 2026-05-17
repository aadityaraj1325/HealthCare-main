<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('address')->nullable();
            $table->string('status')->default('active');   // active, resolved
            $table->text('notes')->nullable();
            $table->string('severity')->default('critical'); // critical, urgent
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_locations');
    }
};

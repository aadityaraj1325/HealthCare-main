<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();            // for subdomain/tenant identification
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('India');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
            $table->string('license_number')->nullable();
            $table->integer('bed_capacity')->default(0);
            $table->string('status')->default('active'); // active, suspended, trial
            $table->string('plan')->default('basic');    // basic, pro, enterprise
            $table->date('plan_expires_at')->nullable();
            $table->json('settings')->nullable();        // per-hospital config
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};

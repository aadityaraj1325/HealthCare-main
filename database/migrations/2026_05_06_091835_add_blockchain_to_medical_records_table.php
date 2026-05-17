<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->string('block_hash', 64)->nullable()->after('notes');       // SHA256 of this record
            $table->string('previous_hash', 64)->nullable()->after('block_hash'); // previous record hash
            $table->string('block_nonce')->nullable()->after('previous_hash');    // integrity nonce
            $table->boolean('is_verified')->default(false)->after('block_nonce'); // blockchain verified
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn(['block_hash', 'previous_hash', 'block_nonce', 'is_verified']);
        });
    }
};

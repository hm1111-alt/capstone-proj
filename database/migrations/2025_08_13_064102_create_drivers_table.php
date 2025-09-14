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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('address')->nullable();
            $table->string('contact_num')->nullable();
            $table->string('position')->nullable();
            $table->string('official_station')->nullable();
            $table->enum('license_type', ['Student','Non-Professional','Professional'])->nullable();
            $table->enum('employment_status', ['Contractual','Permanent'])->nullable();
            $table->enum('availability_status', ['Available','Unavailable'])->default('Available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};

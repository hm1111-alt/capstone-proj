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
// database/migrations/xxxx_xx_xx_create_trip_tickets_table.php
Schema::create('trip_tickets', function (Blueprint $table) {
    $table->id();
    $table->string('ticket_number');
    $table->string('passenger');
    $table->date('date');
    $table->string('destination');
    $table->string('transportation');
    $table->string('status')->default('pending');
    $table->timestamp('started_at')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_tickets');
    }

};

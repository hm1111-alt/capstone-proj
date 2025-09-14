<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('trip_type'); // single or group
            $table->foreignId('travel_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->string('trip_ticket_no')->unique(); // your ticket number
            $table->time('time');
            $table->date('date_from');
            $table->date('date_to');

            $table->json('passengers'); // <-- store passengers as JSON array
            $table->string('purpose');   // <-- add purpose
            $table->string('head_of_the_party');
            $table->string('destination');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_tickets');
    }
};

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
        Schema::create('tbl_trip_tickets', function (Blueprint $table) {
            $table->id();
            $table->time('time');
            $table->date('date_from');
            $table->date('date_to');
            $table->string('emp_name', 150);
            $table->string('trip_ticket_no', 20)->unique(); // format YYYY-MM-0001
            $table->string('destination', 255);
            $table->text('purpose_of_travel');
            $table->string('vehicle', 150);
            $table->string('plate_no', 50);
            $table->string('driver_name', 150);
            $table->time('time_departure');
            $table->date('date_departure');
            $table->timestamps(); // created_at & updated_at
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

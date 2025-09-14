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
       Schema::create('itineraries', function (Blueprint $table) {
    $table->id();
    $table->string('employee_name');
    $table->string('destination');
    $table->text('purpose');
    $table->date('date_from');
    $table->date('date_to')->nullable();
    $table->time('arrival_time')->nullable()->change();
    $table->string('means_of_transportation');
    $table->foreignId('driver_id')->nullable()->constrained('drivers');
    $table->foreignId('vehicle_id')->nullable()->constrained('vehicles');
    $table->string('vehicle_plate_number')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};

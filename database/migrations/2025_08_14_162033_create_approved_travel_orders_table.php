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
    Schema::create('approved_travel_orders', function (Blueprint $table) {
        $table->id();
        $table->string('employee_name');
        $table->string('purpose');
        $table->date('date_from');
        $table->date('date_to');
        $table->string('destination');
        $table->string('status'); // e.g., approved
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approved_travel_orders');
    }
};

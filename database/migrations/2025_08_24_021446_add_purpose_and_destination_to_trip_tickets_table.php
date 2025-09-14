<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('trip_tickets', function (Blueprint $table) {
        // Add purpose and destination columns
        $table->json('purpose')->nullable()->after('passengers');
        $table->json('destination')->nullable()->after('purpose');
    });
}

public function down(): void
{
    Schema::table('trip_tickets', function (Blueprint $table) {
        $table->dropColumn(['purpose', 'destination']);
    });
}
};

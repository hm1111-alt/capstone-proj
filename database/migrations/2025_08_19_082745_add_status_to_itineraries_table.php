<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->string('status')->default('Pending')->change(); // ✅ update existing column
        });
    }

    public function down()
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->string('status')->nullable()->change(); // rollback to nullable
        });
    }
};

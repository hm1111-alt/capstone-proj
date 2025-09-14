<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('travel_orders', function (Blueprint $table) {
        $table->date('date_from')->after('purpose');
        $table->date('date_to')->after('date_from');
    });
}

public function down()
{
    Schema::table('travel_orders', function (Blueprint $table) {
        $table->dropColumn(['date_from', 'date_to']);
    });
}
};

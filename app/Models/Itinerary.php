<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    use HasFactory;

    protected $table = 'tbl_itineraries'; // ✅ match your DB table name

    protected $fillable = [
        'name',
        'position',
        'official_station',
        'purpose_of_travel',
        'date',
        'destination',
        'departure_time',
        'means_of_transportation',
    ];
}

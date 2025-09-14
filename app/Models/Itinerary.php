<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'purpose',
        'destination',
        'date_from',
        'date_to',
        'departure_time',
        'arrival_time',
        'status',
    ];

public function driver()
{
    return $this->belongsTo(Driver::class, 'driver_id');
}

public function vehicle()
{
    return $this->belongsTo(Vehicle::class, 'vehicle_id');
}

public function tripTicket()
{
    return $this->hasOne(TripTicket::class, 'itinerary_id');
}


}

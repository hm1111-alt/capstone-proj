<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TripTicket extends Model
{
    use HasFactory;
    
   protected $fillable = [
        'ticket_number',
        'itinerary_id',
        'driver_id',
        'vehicle_id',
        'status',
        'passengers',
    ];

protected $casts = [
    'passengers' => 'array',
];


    // Relationship to Driver
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // Relationship to Vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Relationship to Travel Order
    public function travelOrder()
    {
        return $this->belongsTo(TravelOrder::class);
    }
    public function itineraries()
{
    return $this->belongsToMany(Itinerary::class, 'trip_ticket_itinerary');
}

public function itinerary()
{
    return $this->belongsTo(Itinerary::class, 'itinerary_id');
}

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    // Add all fields you plan to store
    protected $fillable = [
        'type',
        'model',
        'plate_number',
        'fuel_type',
        'seating_capacity',
        'picture',
        'mileage',
        'status',
    ];

    /**
     * Accessor for picture attribute.
     * Returns default picture if none is set.
     */
    public function getPictureAttribute($value)
    {
        return $value ?: 'images/motorpool_logo.png';
    }

    /**
     * Relationship with TripTicket
     */
    public function trips()
    {
        return $this->hasMany(TripTicket::class, 'vehicle_id');
    }

    /**
     * Relationship with Itinerary
     */
    public function itineraries()
    {
        return $this->hasMany(Itinerary::class, 'vehicle_id');
    }

    
}

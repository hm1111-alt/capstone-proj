<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleTravelRecord extends Model
{
    protected $table = 'vehicle_travel_record'; // singular table name mo
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'trip_ticket_id',
        'driver_name',
        'departure_date',
        'arrival_date',
        'destination',
        'distance_estimation_in_km',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function tripTicket()
    {
        return $this->belongsTo(TripTicket::class);
    }

    public function maintenanceRecords()
{
    return $this->hasMany(MaintenanceRecord::class, 'vehicle_travel_record_id');
}

}

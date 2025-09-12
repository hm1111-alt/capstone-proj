<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'classification',
        'plate_no',
        'model',
        'fuel_type',
        'seating_capacity',
        'vehicle_registration_date',
        'status',
        'image'
    ];


    public function maintenanceRecords()
{
    return $this->hasMany(MaintenanceRecord::class, 'vehicle_id');
}
    public function travelRecords()
{
    return $this->hasMany(VehicleTravelRecord::class, 'vehicle_id');
}

}

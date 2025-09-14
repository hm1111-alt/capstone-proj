<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Driver extends Authenticatable
{
    use HasFactory;

protected $fillable = [
    'first_name',
    'last_name',
    'email',
    'password',
    'address',
    'contact_num',
    'availability_status',
    'position',
    'official_station',
    'license_type',
    'employment_status',
];
public function getNameAttribute() {
    return $this->first_name . ' ' . $this->last_name;
}
   // Define relationship with TripTicket
    public function trips()
{
    return $this->hasMany(TripTicket::class, 'driver_id');
}
    // Auto-hash password
   public function setPasswordAttribute($password)
{
    $this->attributes['password'] = bcrypt($password);
}
public function itineraries()
{
    return $this->hasMany(Itinerary::class, 'driver_id');
}



}

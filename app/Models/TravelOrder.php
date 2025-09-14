<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelOrder extends Model
{
    protected $fillable = [
    'employee_name',
    'destination',
    'approval_status',
    'date_from',
    'date_to',
    // etc...
];

    public function employees()
{
    return $this->belongsToMany(Employee::class, 'travel_order_employee', 'travel_order_id', 'employee_id');
}public function itineraries()
{
    return $this->hasMany(Itinerary::class, 'travel_order_id'); 
}

}

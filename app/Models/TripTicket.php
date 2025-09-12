<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripTicket extends Model
{
    use HasFactory;

    // Explicitly set the table name (since it’s not plural by default)
    protected $table = 'tbl_trip_tickets';

    // Allow mass assignment for these fields
    protected $fillable = [
        'time',
        'date_from',
        'date_to',
        'emp_name',
        'trip_ticket_no',
        'destination',
        'purpose_of_travel',
        'vehicle',
        'plate_no',
        'driver_name',
        'time_departure',
        'date_departure',
    ];

    // If you want Laravel to manage created_at and updated_at
    public $timestamps = true;
}

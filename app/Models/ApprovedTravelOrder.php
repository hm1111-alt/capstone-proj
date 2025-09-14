<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovedTravelOrder extends Model
{
    use HasFactory;

  protected $fillable = [
    'employee_name',
    'destination',
    'approval_status',
    'date_from',
    'date_to',
    // etc...
];

}

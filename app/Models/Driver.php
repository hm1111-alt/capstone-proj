<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $table = 'drivers'; // kasi schema mo "drivers" hindi "tbl_drivers"

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'contact_num',
        'address',
        'position',
        'official_station',
        'license_type',
        'employment_status',
        'availability_status',
    ];
}

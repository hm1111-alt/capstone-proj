<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Trip;
use App\Models\TripTicket;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get counts from your models
        $driversCount = Driver::count();
        $vehiclesCount = Vehicle::count();
        $completedCount = TripTicket::where('status', 'Completed')->count();
        $ongoingCount = TripTicket::where('status', 'On-going')->count();

        // Pass data to the dashboard view
        return view('dashboard', compact(
            'driversCount',
            'vehiclesCount',
            'completedCount',
            'ongoingCount'
        ));
    }
}

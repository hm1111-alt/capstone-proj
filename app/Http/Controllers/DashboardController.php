<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // You can replace these hardcoded counts with real queries
        return view('dashboard', [
            'driversCount' => 10,
            'vehiclesCount' => 5,
            'completedCount' => 3,
            'ongoingCount' => 2,
        ]);
    }
}

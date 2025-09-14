<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelOrder;
use App\Models\Vehicle;
use App\Models\Driver;

class ApprovedTravelOrderController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default 10 per page
        $search = $request->get('search', '');

        $approvedOrders = TravelOrder::with('itineraries') // load itineraries
            ->when($search, function ($query) use ($search) {
                // Search if input looks like YYYYMMDD
                if (preg_match('/^\d{8}$/', $search)) {
                    $searchDate = substr($search, 0, 4) . '-' . substr($search, 4, 2) . '-' . substr($search, 6, 2);
                    $query->where(function ($q) use ($searchDate) {
                        $q->where('date_from', 'like', "%{$searchDate}%")
                          ->orWhere('date_to', 'like', "%{$searchDate}%");
                    });
                } else {
                    // General search on other columns
                    $query->where(function ($q) use ($search) {
                        $q->where('id', 'like', "%{$search}%")
                          ->orWhere('employee_name', 'like', "%{$search}%")
                          ->orWhere('destination', 'like', "%{$search}%")
                          ->orWhere('purpose', 'like', "%{$search}%")
                          ->orWhere('status', 'like', "%{$search}%");
                    });
                }
            })
            ->where('status', 'approved')
            ->orderBy('date_from', 'asc')
            ->paginate($perPage);

        // Fetch drivers and vehicles for modal dropdowns
        $drivers = Driver::all();
        $vehicles = Vehicle::all();

        // Return view with all necessary data
        return view('admin.approvedTravelOrder.index', compact(
            'approvedOrders',
            'drivers',
            'vehicles',
            'perPage'
        ));
    }
    public function storeItinerary(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'employee_name' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'purpose' => 'required|string',
        'date_from' => 'required|date',
        'date_to' => 'nullable|date',
        'departure_time' => 'required',
        'means_of_transportation' => 'required|string',
        'driver_id' => 'required|exists:drivers,id',
        'vehicle_id' => 'required|exists:vehicles,id',
        'vehicle_plate_number' => 'required|string',
    ]);

    // Create new itinerary
    \App\Models\Itinerary::create($validated);

    return redirect()->back()->with('success', 'Itinerary created successfully!');
}

}

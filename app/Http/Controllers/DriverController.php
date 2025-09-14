<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class DriverController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');
    $position = $request->input('position');

    // Get all unique positions for dropdown
    $positions = Driver::select('position')->distinct()->pluck('position');

    // Query drivers with optional search & position filter
    $drivers = Driver::query()
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('contact_num', 'like', "%{$search}%")
                  ->orWhere('license_type', 'like', "%{$search}%")
                  ->orWhere('availability_status', 'like', "%{$search}%");
            });
        })
        ->when($position, fn($q) => $q->where('position', $position))
        ->paginate(10) // limit 10 per page
        ->withQueryString(); // preserve search & filter in pagination links

    // Handle AJAX request for live search + filter + pagination
    if ($request->ajax()) {
        $table_html = view('drivers.partials.driver_table', compact('drivers'))->render();
        $pagination_html = view('drivers.partials.pagination', compact('drivers'))->render();

        return response()->json([
            'table_html' => $table_html,
            'pagination_html' => $pagination_html
        ]);
    }

    return view('drivers.index', compact('drivers', 'positions', 'search', 'position'));
}

    // Store new driver
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email',
            'password' => 'required|confirmed|min:6',
            'address' => 'nullable|string|max:255',
            'contact_num' => 'nullable|string|max:255',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);

        Driver::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // always hash passwords
            'address' => $request->address,
            'contact_num' => $request->contact_num,
            'availability_status' => $request->availability_status,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Driver added successfully!']);
        }

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully!');
    }


    // Live search method
public function liveSearch(Request $request)
{
    $query = $request->get('query', '');
    $drivers = Driver::where('first_name', 'like', "%{$query}%")
        ->orWhere('last_name', 'like', "%{$query}%")
        ->paginate(5);

    $table_html = view('drivers.partials.driver_table', compact('drivers'))->render();
    $pagination_html = view('drivers.partials.pagination', compact('drivers'))->render();

    return response()->json([
        'table_html' => $table_html,
        'pagination_html' => $pagination_html
    ]);
}

public function update(Request $request, $id)
{
    $driver = Driver::find($id);

    if (!$driver) {
        return response()->json([
            'message' => 'Driver not found'
        ], 404);
    }

    $driver->first_name = $request->first_name;
    $driver->last_name = $request->last_name;
    $driver->email = $request->email; // optional
    $driver->address = $request->address;
    $driver->contact_num = $request->contact_num;
    $driver->position = $request->position;
    $driver->official_station = $request->official_station;
    $driver->save();

    // Return updated driver as JSON
    return response()->json($driver);
}


public function show(Driver $driver, Request $request)
{
    $trips = $driver->itineraries()  // or tripTickets()
        ->where('status', 'Completed')
        ->orderByDesc('date_from');

    // Optional: live search
    if ($request->has('search')) {
        $search = strtolower($request->search);
        $trips = $trips->where(function($query) use ($search) {
            $query->whereHas('vehicle', function($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%");
            })
            ->orWhere('destination', 'like', "%{$search}%");
        });
    }

    $trips = $trips->get();

    return view('drivers.show', compact('driver', 'trips'));
}

public function generatePDF(Request $request, $driverId)
{
    $driver = Driver::findOrFail($driverId);

    // Get selected trip IDs from the request
    $tripIds = $request->input('trips', []); // array of selected trip IDs

    // Filter trips by selected IDs
    $trips = $driver->trips()
        ->where('status', 'Completed')
        ->whereIn('id', $tripIds)
        ->get();

    $pdf = Pdf::loadView('drivers.pdf', compact('driver', 'trips'));

    return $pdf->stream($driver->first_name . '_Selected_Trips.pdf'); // opens in browser
}

}

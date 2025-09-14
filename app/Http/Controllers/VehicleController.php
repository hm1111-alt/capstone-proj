<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    /**
     * Show vehicle creation form
     */
    public function create()
    {
        return view('vehicles.create'); 
    }

    /**
     * Display a listing of vehicles with search and filter
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $type   = $request->get('type', '');

        $query = Vehicle::query();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

       $vehicles = $query->orderBy('created_at', 'desc')->paginate(10);
        $vehicleTypes = Vehicle::select('type')->distinct()->pluck('type');

        if ($request->ajax()) {
            return response()->json([
                'html'       => view('vehicles.partials.vehicle_table', compact('vehicles'))->render(),
                'pagination' => view('vehicles.partials.pagination', compact('vehicles'))->render(),
            ]);
        }

        return view('vehicles.index', compact('vehicles', 'vehicleTypes', 'search', 'type'));

        
    }

public function show($id)
{
    $vehicle = Vehicle::findOrFail($id); // fetch ONE vehicle
    return view('vehicles.show', compact('vehicle')); // pass it as $vehicle
}


    public function archive($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->status = 'Archived';
        $vehicle->save();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle archived successfully.');
    }

    /**
     * Live Search for AJAX (optional feature)
     */
    public function liveSearch(Request $request)
    {
        $search = $request->get('query', '');

        $vehicles = Vehicle::query()
            ->when($search, function($q, $search) {
                $q->where('model', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%");
            })
            ->paginate(5);

        return response()->json([
            'html'       => view('vehicles.partials.vehicle_table', compact('vehicles'))->render(),
            'pagination' => view('vehicles.partials.pagination', compact('vehicles'))->render(),
        ]);
    }

    /**
     * Store a newly created vehicle
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'model'            => 'required|string|max:255',
            'type'             => 'required|string|max:255',
            'plate_number'     => 'required|string|max:255|unique:vehicles,plate_number',
            'fuel_type'        => 'nullable|string|max:255',
            'seating_capacity' => 'nullable|integer',
            'picture'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['fuel_type']        = $data['fuel_type'] ?? 'N/A';
        $data['seating_capacity'] = $data['seating_capacity'] ?? 0;
        $data['mileage']          = 0;
        $data['status']           = 'Active';

      if ($request->hasFile('picture')) {
    $imagePath = $request->file('picture')->store('vehicles', 'public');
    $data['picture'] = $imagePath; // vehicles/xxx.jpg
} else {
    $data['picture'] = null; // don’t save fallback
}


        $vehicle = Vehicle::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html'    => view('vehicles.partials.vehicle_row', compact('vehicle'))->render()
            ]);
        }

        return redirect()->back()->with('success', 'Vehicle added successfully!');
    }


    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('vehicles.partials.edit_modal', compact('vehicle'));
    }

    public function update(Request $request, $id)
{
    $vehicle = Vehicle::findOrFail($id);

    $data = $request->validate([
        'model'            => 'required|string|max:255',
        'type'             => 'required|string|max:255',
        'plate_number'     => 'required|string|max:255|unique:vehicles,plate_number,' . $vehicle->id,
        'fuel_type'        => 'nullable|string|max:255',
        'seating_capacity' => 'nullable|integer',
        'picture'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data['fuel_type'] = $data['fuel_type'] ?? 'N/A';
    $data['seating_capacity'] = $data['seating_capacity'] ?? 0;

    if ($request->hasFile('picture')) {
        $imagePath = $request->file('picture')->store('vehicles', 'public');
        $data['picture'] = $imagePath;
    }

    $vehicle->update($data);

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'vehicle_id' => $vehicle->id,
            'html'    => view('vehicles.partials.vehicle_row', compact('vehicle'))->render()
        ]);
    }

    return redirect()->back()->with('success', 'Vehicle updated successfully!');
}
public function maintenance($id)
{
    $vehicle = Vehicle::with('itineraries.driver')->findOrFail($id);
    return view('vehicles.maintenance', compact('vehicle')); // include folder name
}


}

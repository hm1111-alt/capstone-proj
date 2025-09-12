<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request; 
use Barryvdh\DomPDF\Facade\Pdf;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::all();
        return view('admin.vehicles.index', compact('vehicles'));
    }

      public function show($id, Request $request)
{
    $vehicle = Vehicle::with(['travelRecords', 'maintenanceRecords'])->findOrFail($id);

    // Default: travel records
    $section = $request->query('section', 'travel');

    return view('admin.vehicles.show', compact('vehicle', 'section'));
}


 

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'classification' => 'required',
            'plate_no' => 'required|unique:vehicles,plate_no,' . $vehicle->id,
            'model' => 'required',
            'fuel_type' => 'required',
            'seating_capacity' => 'required|integer',
            'vehicle_registration_date' => 'required|date',
            'status' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vehicles', 'public');
        }

        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle updated successfully!');
    }

    public function maintenance($id)
{
    $vehicle = Vehicle::with('maintenanceRecords')->findOrFail($id);
    return view('admin.vehicles.maintenance', compact('vehicle'));
}

public function generateTravelRecordsPDF($id)
{
    $vehicle = Vehicle::with('travelRecords.driver')->findOrFail($id);

    $pdf = Pdf::loadView('admin.vehicles.travel_records_pdf', compact('vehicle'));

    return $pdf->download('vehicle_travel_records_'.$vehicle->id.'.pdf');
}
}

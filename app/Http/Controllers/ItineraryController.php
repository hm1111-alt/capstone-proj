<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ItineraryController extends Controller
{
    public function index(Request $request)
    {
        $query = Itinerary::with(['driver', 'vehicle']);

        // Optional: search by driver name or destination
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('driver', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })->orWhere('destination', 'like', "%$search%");
        }

        // Order by newest created first
        $itineraries = $query->orderBy('created_at', 'desc')->paginate(10);

        $drivers = Driver::all();
        $vehicles = Vehicle::all();

        // Separate itineraries by status
        $pendingItineraries = Itinerary::with(['driver', 'vehicle'])
            ->where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $onGoingItineraries = Itinerary::with(['driver', 'vehicle'])
            ->where('status', 'On-going')
            ->orderBy('created_at', 'desc')
            ->get();

        $completedItineraries = Itinerary::with(['driver', 'vehicle'])
            ->where('status', 'Completed')
            ->orderBy('created_at', 'desc')
            ->get();

        // Return a single view
        return view('admin.itineraries.index', compact(
            'itineraries',
            'drivers',
            'vehicles',
            'pendingItineraries',
            'onGoingItineraries',
            'completedItineraries'
        ));

    $drivers = Driver::all();

    $query = Itinerary::with(['driver', 'vehicle']);

    if ($request->driver_id) {
        $query->where('driver_id', $request->driver_id);
    }

$pendingItineraries = (clone $query)->where('status', 'Pending')->get();
$onGoingItineraries = (clone $query)->where('status', 'On-going')->get();
$completedItineraries = (clone $query)->where('status', 'Completed')->get();

return view('admin.itineraries.index', compact(
    'drivers', 'pendingItineraries', 'onGoingItineraries', 'completedItineraries'
));


    }

    // Show single itinerary
  public function show(Itinerary $itinerary)
{
    return response()->json([
        'id' => $itinerary->id,
        'driver_name' => $itinerary->driver->name ?? '-',
        'vehicle_model' => $itinerary->vehicle->model ?? null,
        'vehicle_plate' => $itinerary->vehicle->plate_number ?? null,
        'purpose' => $itinerary->purpose,
        'destination' => $itinerary->destination,
        'date_from' => $itinerary->date_from,
        'date_to' => $itinerary->date_to,
        'status' => $itinerary->status,
    ]);
}
    // Store new itinerary via AJAX
  public function store(Request $request)
{
    $validated = $request->validate([
        'driver_id'      => 'required|exists:drivers,id',
        'vehicle_id'     => 'required|exists:vehicles,id',
        'purpose'        => 'required|string|max:255',
        'destination'    => 'required|string|max:255',
        'date_from'      => 'required|date',
        'date_to'        => 'required|date|after_or_equal:date_from',
        'departure_time' => 'required',
    ]);

    $validated['status'] = 'Pending';

    $itinerary = Itinerary::create($validated);

    $row = view('admin.itineraries.partials.row', compact('itinerary'))->render();

    return response()->json([
        'success' => true,
        'row'     => $row,
    ]);
}


    // Edit itinerary
 public function edit(Itinerary $itinerary)
{
    return response()->json($itinerary);
}


    // Update itinerary (AJAX)
public function update(Request $request, Itinerary $itinerary)
{
    $validated = $request->validate([
        'driver_id' => 'required|exists:drivers,id',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'purpose' => 'required|string',
        'destination' => 'required|string',
        'date_from' => 'required|date',
        'date_to' => 'required|date',
        'status' => 'required|in:Pending,On-going,Completed',
    ]);

    $itinerary->update($validated);

    // Load related data
    $itinerary->load('driver', 'vehicle');

    if($request->ajax()){
        return response()->json([
            'success' => true,
            'itinerary' => [
                'id' => $itinerary->id,
                'driver_name' => $itinerary->driver ? $itinerary->driver->first_name . ' ' . $itinerary->driver->last_name : '-',
                'vehicle_model' => $itinerary->vehicle ? $itinerary->vehicle->model : null,
                'vehicle_plate' => $itinerary->vehicle ? $itinerary->vehicle->plate_number : null,
                'purpose' => $itinerary->purpose,
                'destination' => $itinerary->destination,
                'date_from' => $itinerary->date_from,
                'date_to' => $itinerary->date_to,
                'status' => $itinerary->status,
            ]
        ]);
    }

    return redirect()->route('itineraries.index')->with('success','Itinerary updated');
}


    // Archive itinerary
    public function archive($id)
    {
        $itinerary = Itinerary::findOrFail($id);
        $itinerary->status = 'Archived';
        $itinerary->save();

        return redirect()->route('itineraries.index')
                         ->with('success', 'Itinerary archived successfully.');
    }

    // Get available drivers
    public function availableDrivers(Request $request)
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to') ?: $dateFrom;

        $drivers = Driver::whereDoesntHave('itineraries', function ($query) use ($dateFrom, $dateTo) {
            $query->where(function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sub) use ($dateFrom, $dateTo) {
                    $sub->where('date_from', '<=', $dateTo)
                        ->where(function ($inner) use ($dateFrom) {
                            $inner->whereNull('date_to')
                                  ->orWhere('date_to', '>=', $dateFrom);
                        });
                });
            });
        })->get();

        return response()->json($drivers);
    }

    public function availableResources(Request $request)
{
    $dateFrom = $request->input('date_from');
    $dateTo   = $request->input('date_to');

    // Get booked driver IDs in that date range
    $bookedDrivers = \App\Models\Itinerary::whereBetween('date_from', [$dateFrom, $dateTo])
        ->orWhereBetween('date_to', [$dateFrom, $dateTo])
        ->pluck('driver_id');

    // Get booked vehicle IDs in that date range
    $bookedVehicles = \App\Models\Itinerary::whereBetween('date_from', [$dateFrom, $dateTo])
        ->orWhereBetween('date_to', [$dateFrom, $dateTo])
        ->pluck('vehicle_id');

    // Get available drivers and vehicles
    $drivers = \App\Models\Driver::whereNotIn('id', $bookedDrivers)->get();
    $vehicles = \App\Models\Vehicle::whereNotIn('id', $bookedVehicles)->get();

    return response()->json([
        'drivers' => $drivers,
        'vehicles' => $vehicles
    ]);
}
public function generatePDF(Request $request)
{
    $ids = $request->query('ids');

    if (!$ids || count($ids) === 0) {
        return redirect()->back()->with('error', 'No itineraries selected.');
    }

    $itineraries = Itinerary::whereIn('id', $ids)
                    ->with(['driver', 'vehicle'])
                    ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.itineraries.pdf', compact('itineraries'))
              ->setPaper('a4', 'portrait');

    return $pdf->stream('itineraries.pdf');
}

    public function generateReport(Request $request)
    {
        // Get selected itineraries
        $ids = $request->ids ?? [];
        $itineraries = Itinerary::with(['driver', 'vehicle'])
                        ->whereIn('id', $ids)
                        ->get();

        if ($itineraries->isEmpty()) {
            return back()->with('error', 'No itineraries found.');
        }

        // STEP 1: Load Excel template
        $path = storage_path('app/templates/itinerary_template.xlsx');

        // STEP 2: Fill Excel with itineraries
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();

        $row = 2; // Assuming row 1 is headers
        foreach ($itineraries as $itinerary) {
            $sheet->setCellValue("A$row", $itinerary->id);
            $sheet->setCellValue("B$row", $itinerary->driver->name ?? '-');
            $sheet->setCellValue("C$row", $itinerary->vehicle->plate_number ?? '-');
            $sheet->setCellValue("D$row", $itinerary->purpose);
            $sheet->setCellValue("E$row", $itinerary->destination);
            $sheet->setCellValue("F$row", $itinerary->date_from . " - " . $itinerary->date_to);
            $sheet->setCellValue("G$row", $itinerary->status);
            $row++;
        }

        // STEP 3: Convert Excel → HTML (DomPDF can read this)
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Html($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $html = ob_get_clean();

        // STEP 4: Generate PDF from HTML
        $pdf = Pdf::loadHTML($html);

        return $pdf->stream('itineraries.pdf');
    }
 
    public function availability(Request $request)
{
    $dateFrom = $request->input('date_from');
    $dateTo = $request->input('date_to');
    $currentItineraryId = $request->input('current_id'); // optional, for editing

    // Get drivers not assigned to any itinerary in this date range (excluding current)
    $drivers = Driver::whereDoesntHave('itineraries', function($q) use ($dateFrom, $dateTo, $currentItineraryId){
        $q->where(function($q2) use ($dateFrom, $dateTo){
            $q2->whereBetween('date_from', [$dateFrom, $dateTo])
               ->orWhereBetween('date_to', [$dateFrom, $dateTo])
               ->orWhere(function($q3) use ($dateFrom, $dateTo){
                    $q3->where('date_from', '<=', $dateFrom)
                       ->where('date_to', '>=', $dateTo);
               });
        });
        if($currentItineraryId){
            $q->where('id', '!=', $currentItineraryId);
        }
    })->get();

    // Get vehicles not assigned similarly
    $vehicles = Vehicle::whereDoesntHave('itineraries', function($q) use ($dateFrom, $dateTo, $currentItineraryId){
        $q->where(function($q2) use ($dateFrom, $dateTo){
            $q2->whereBetween('date_from', [$dateFrom, $dateTo])
               ->orWhereBetween('date_to', [$dateFrom, $dateTo])
               ->orWhere(function($q3) use ($dateFrom, $dateTo){
                    $q3->where('date_from', '<=', $dateFrom)
                       ->where('date_to', '>=', $dateTo);
               });
        });
        if($currentItineraryId){
            $q->where('id', '!=', $currentItineraryId);
        }
    })->get();

    return response()->json([
        'drivers' => $drivers,
        'vehicles' => $vehicles
    ]);
}
}
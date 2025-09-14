<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\TripTicket;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Vehicle;


class TripTicketController extends Controller
{
   public function index()
{
    // Fetch all trip tickets with driver, vehicle, and itinerary
    $tripTickets = TripTicket::with(['driver', 'vehicle', 'itinerary'])->get();

    // Fetch only itineraries with 'Pending' status AND without a trip ticket
    $itineraries = Itinerary::with(['driver', 'vehicle'])
                            ->where('status', 'Pending')
                            ->whereDoesntHave('tripTicket')
                            ->get();

    // Fetch all drivers and vehicles for the edit modal
    $drivers = Driver::all();
    $vehicles = Vehicle::all();

    // Pass all variables to the view
    return view('trip_ticket.index', compact('tripTickets', 'itineraries', 'drivers', 'vehicles'));
}


    public function store(Request $request)
    {
        $request->validate([
            'itinerary_id' => 'required|exists:itineraries,id',
            'passengers'   => 'required|array|min:1|max:25',
            'passengers.*' => 'string|max:255',
        ]);

        $itinerary = Itinerary::with(['driver', 'vehicle'])->findOrFail($request->itinerary_id);

        // Generate unique ticket number
      $year = now()->format('Y');
$month = now()->format('m');

// Get the last ticket number overall
$latestTicket = TripTicket::orderByDesc('id')->first();

// Determine next global incremental number
if ($latestTicket && preg_match('/-(\d+)$/', $latestTicket->ticket_number, $matches)) {
    $nextNumber = (int)$matches[1] + 1;
} else {
    $nextNumber = 1; // start from 1 for the first ticket ever
}

// Generate ticket number in format YYYY-MM-N
$ticketNumber = $year . '-' . $month . '-' . $nextNumber;

        // Create TripTicket with status 'Pending'
        $ticket = TripTicket::create([
            'ticket_number' => $ticketNumber,
            'itinerary_id'  => $itinerary->id,
            'driver_id'     => $itinerary->driver->id ?? null,
            'vehicle_id'    => $itinerary->vehicle->id ?? null,
            'status'        => 'Pending',
            'passengers'    => $request->passengers, // Use casted array
        ]);

        // Update itinerary status to match the trip ticket
        $itinerary->status = $ticket->status;
        $itinerary->save();

        return redirect()->back()->with('success', 'Trip Ticket created successfully!');
    }

    public function start($id, Request $request)
    {
        $ticket = TripTicket::findOrFail($id);

        $request->validate([
            'requirements' => 'required|array',
        ]);

        $ticket->status = 'On-going';
        $ticket->save();

        // Update itinerary status
        if ($ticket->itinerary) {
            $ticket->itinerary->status = $ticket->status;
            $ticket->itinerary->save();
        }

        return redirect()->back()->with('success', 'Trip started successfully!');
        
    }

    public function end($id, Request $request)
{
    $ticket = TripTicket::with('vehicle', 'itinerary')->findOrFail($id);

    $request->validate([
        'requirements' => 'required|array',
        'requirements.*' => 'required',
        'distance' => 'required|numeric|min:0',
    ]);

    // Update ticket status
    $ticket->status = 'Completed';
    $ticket->save();

    // Update itinerary status
    if ($ticket->itinerary) {
        $ticket->itinerary->status = $ticket->status;
        $ticket->itinerary->save();
    }

    // Update vehicle mileage
    if ($ticket->vehicle) {
        $ticket->vehicle->mileage = ($ticket->vehicle->mileage ?? 0) + $request->distance;
        $ticket->vehicle->save();
    }

    return redirect()->back()->with('success', 'Trip ended successfully! Vehicle mileage updated.');
}

    public function archive($id)
{
    $ticket = TripTicket::findOrFail($id);
    $ticket->status = 'archived';
    $ticket->save();

    return redirect()->route('trip_ticket.index')->with('success', 'Trip ticket archived successfully!');
}
public function show(TripTicket $tripTicket)
{
    return response()->json([
        'id' => $tripTicket->id,
        'driver_name' => optional($tripTicket->driver)->first_name . ' ' . optional($tripTicket->driver)->last_name,
        'passengers' => $tripTicket->passengers, // comma-separated if stored as array
        'vehicle_brand' => optional($tripTicket->vehicle)->brand,
        'vehicle_model' => optional($tripTicket->vehicle)->model,
        'vehicle_plate' => optional($tripTicket->vehicle)->plate_number,
        'purpose' => $tripTicket->purpose,
        'destination' => $tripTicket->destination,
        'date_from' => optional($tripTicket->itinerary)->date_from,
        'date_to' => optional($tripTicket->itinerary)->date_to,
        'status' => $tripTicket->status,
    ]);
}
public function create()
{
    // Only itineraries that do not yet have a trip ticket
    $itineraries = Itinerary::whereDoesntHave('tripTicket')->get();

    return view('trip_ticket.create', compact('itineraries'));
}


}

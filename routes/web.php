<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Auth;
// use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApprovedTravelOrderController;
use App\Http\Controllers\TripTicketController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ItineraryController;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Http\Controllers\ItineraryPdfController;
use App\Http\Controllers\Auth\LoginController;



Route::get('/drivers/{driver}/generate-pdf', [DriverController::class, 'generatePDF'])->name('drivers.generatePDF');



Route::get('/vehicles/{id}/maintenance', [VehicleController::class, 'maintenance'])->name('vehicles.maintenance');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');
Route::get('/vehicles/{id}/history-ajax', [VehicleController::class, 'historyAjax'])->name('vehicles.history.ajax');


Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');

Route::get('vehicles/{vehicle}/maintenance', [VehicleController::class, 'showMaintenance'])
    ->name('vehicles.maintenance');

Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

Route::get('/itineraries/{id}/download-pdf', [ItineraryPdfController::class, 'downloadAsPdf'])
    ->name('itineraries.downloadPdf');

Route::resource('trip_ticket', TripTicketController::class)->except(['edit', 'update', 'destroy']);

Route::get('/itineraries/availability', [ItineraryController::class, 'availability'])->name('itineraries.availability');

// Generate PDF for selected itineraries
Route::get('itineraries/generate-pdf', [ItineraryController::class, 'generatePDF'])
     ->name('itineraries.generatePDF');

// Resource routes for itineraries (CRUD)
Route::resource('itineraries', ItineraryController::class);

// Extra route for ending trip
Route::post('tripTickets/{id}/end', [TripTicketController::class, 'endTrip'])->name('tripTickets.end');

// routes/web.php
Route::resource('trip_ticket', App\Http\Controllers\TripTicketController::class);
// Route::resource('trip-tickets', TripTicketController::class);
Route::resource('tripTickets', TripTicketController::class);
Route::get('/trip-tickets/{id}/show', [TripTicketController::class, 'show'])->name('tripTickets.show');

Route::post('/tripTickets/{id}/start', [TripTicketController::class, 'start'])->name('tripTickets.start');
Route::post('/tripTickets/{id}/end', [TripTicketController::class, 'end'])->name('tripTickets.end');

Route::post('/trip-tickets/{id}/archive', [TripTicketController::class, 'archive'])
    ->name('tripTickets.archive');
Route::get('/trip-tickets/{tripTicket}', [TripTicketController::class, 'show'])->name('tripTickets.show');
Route::patch('/tripTickets/{id}', [App\Http\Controllers\TripTicketController::class, 'update'])->name('tripTickets.update');

// Route::get('/trip-ticket/search', [TripTicketController::class, 'liveSearch'])->name('trip_ticket.search');
// Route::get('/trip-ticket/available', [TripTicketController::class, 'available'])->name('trip_ticket.available');
Route::get('/approved-travel-order/{id}', [ApprovedTravelOrderController::class, 'getOrder'])->name('approvedTravelOrder.get');
Route::get('/vehicles/live-search', [VehicleController::class, 'liveSearch'])->name('vehicles.liveSearch');
Route::get('/trip_ticket/{id}', [TripTicketController::class, 'show'])->name('trip_ticket.show');
Route::get('/trip_ticket/start', [TripTicketController::class, 'start'])->name('trip_ticket.start');
Route::get('/approved-travel-order', [ApprovedTravelOrderController::class, 'index'])->name('approvedTravelOrder.index');
Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
Route::put('/vehicles/{id}/archive', [VehicleController::class, 'archive'])->name('vehicles.archive');
Route::post('/vehicles/store', [VehicleController::class, 'store'])->name('vehicles.store');
Route::put('/drivers/{driver}/archive', [DriverController::class, 'archive'])->name('drivers.archive');

Route::get('/drivers/live-search', [DriverController::class, 'liveSearch'])->name('drivers.liveSearch');
Route::get('vehicles/live-search', [VehicleController::class, 'liveSearch'])->name('vehicles.liveSearch');
Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
Route::resource('drivers', DriverController::class)->except(['edit', 'create']);
Route::get('drivers/live-search', [DriverController::class, 'liveSearch'])->name('drivers.liveSearch');
Route::get('/approved-travel-order', [ApprovedTravelOrderController::class, 'index'])
     ->name('approvedTravelOrder.index');
// Trip Ticket Routes (cleaned up)
// Route::get('/trip-tickets/create', [TripTicketController::class, 'create'])->name('trip_ticket.create');
// Route::post('/trip-tickets', [TripTicketController::class, 'store'])->name('trip_ticket.store');
// Route::get('/trip-tickets', [TripTicketController::class, 'index'])->name('trip_ticket.index');

Route::get('/trip_ticket/create', [TripTicketController::class, 'create'])->name('trip_ticket.create');
Route::post('/trip_ticket/store', [TripTicketController::class, 'store'])->name('trip_ticket.store');
Route::get('/trip_ticket', [TripTicketController::class, 'index'])->name('trip_ticket.index');

Route::get('/approved-travel-orders', [ApprovedTravelOrderController::class, 'index'])
     ->name('approvedTravelOrder.index');
Route::get('/trip_ticket/next_number', [TripTicketController::class, 'nextNumber'])->name('trip_ticket.next_number');
Route::get('/travel-orders/{id}/employees', [TripTicketController::class, 'getEmployeesByTravelOrder']);
// web.php
Route::get('/trip_ticket/available', [TripTicketController::class, 'available'])->name('trip_ticket.available');
Route::get('/approved-orders', [ApprovedTravelOrderController::class, 'index'])->name('approvedTravelOrder.index');

// Guest routes for password reset
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    });
});

// ------------------- Authenticated Routes ------------------- //
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Approved Travel Orders
    Route::get('/approved-travel-orders', [ApprovedTravelOrderController::class, 'index'])
        ->name('approvedTravelOrder.index');

    // Vehicles
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

    // Drivers
    Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');

    // Trip Tickets
    // Route::get('/trip-tickets', [TripTicketController::class, 'index'])->name('trip_ticket.index');

    // Future Itinerary routes (uncomment when ready)
    // Route::get('/itinerary', [ItineraryController::class, 'index'])->name('itinerary.index');
});

// ------------------- Development / Debug Routes ------------------- //
Route::get('/db-test', function () {
    $tables = DB::select('SHOW TABLES');
    $firstTable = $tables[0] ?? null;

    if ($firstTable) {
        $tableName = array_values((array) $firstTable)[0];
        $rows = DB::table($tableName)->limit(5)->get();

        return response()->json([
            'table' => $tableName,
            'rows_sample' => $rows,
        ]);
    }

    return 'No tables found in the database.';
});
// routes/web.php
// Route::middleware(['auth', 'prevent-back-history'])->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// });

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
Route::resource('vehicles', VehicleController::class);

// If you want a route for generating PDF (POST)
Route::post('drivers/generate-pdf', [DriverController::class, 'generatePdf'])->name('drivers.generatePdf');
Route::resource('drivers', DriverController::class);

Route::prefix('vehicles')->name('vehicles.')->group(function () {
    Route::get('/', [VehicleController::class, 'index'])->name('index');
    Route::post('/generate-pdf', [VehicleController::class, 'generatePdf'])->name('generatePdf'); // <- Add this
    Route::get('/create', [VehicleController::class, 'create'])->name('create');
    Route::post('/', [VehicleController::class, 'store'])->name('store');
    Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('show');
    Route::delete('/{vehicle}', [VehicleController::class, 'destroy'])->name('destroy');
});
Route::get('/available-resources', [ItineraryController::class, 'availableResources'])->name('available-resources');

// ------------------- Itinerary Routes ------------------- //
// List all itineraries (GET) — index page
Route::get('/itineraries', [ItineraryController::class, 'index'])->name('itineraries.index');

// Show create form (GET)
Route::get('/itineraries/create', [ItineraryController::class, 'create'])->name('itineraries.create');

// Store new itinerary (POST)

// Show a single itinerary (GET)
Route::get('/itineraries/{itinerary}', [ItineraryController::class, 'show'])->name('itineraries.show');

// Optional: edit/update/delete (if needed)
Route::get('/itineraries/{itinerary}/edit', [ItineraryController::class, 'edit'])->name('itineraries.edit');
Route::put('/itineraries/{itinerary}', [ItineraryController::class, 'update'])->name('itineraries.update');
Route::delete('/itineraries/{itinerary}', [ItineraryController::class, 'destroy'])->name('itineraries.destroy');

// web.php
Route::get('/drivers/available', [ItineraryController::class, 'availableDrivers'])
     ->name('drivers.available');
Route::resource('itineraries', App\Http\Controllers\ItineraryController::class);
Route::get('itineraries/available-drivers', [ItineraryController::class, 'availableDrivers']);
Route::get('itineraries/available-vehicles', [ItineraryController::class, 'availableVehicles']);


Route::resource('itineraries', ItineraryController::class);

// List all itineraries
Route::get('/itineraries', [ItineraryController::class, 'index'])->name('itineraries.index');

// Store new itinerary via AJAX
Route::post('/itineraries', [ItineraryController::class, 'store'])->name('itineraries.store');

// Show single itinerary
Route::get('/itineraries/{itinerary}', [ItineraryController::class, 'show'])->name('itineraries.show');

// Edit itinerary
Route::get('/itineraries/{itinerary}/edit', [ItineraryController::class, 'edit'])->name('itineraries.edit');

// Update itinerary
Route::put('/itineraries/{itinerary}', [ItineraryController::class, 'update'])->name('itineraries.update');

// Archive itinerary
Route::post('/itineraries/{itinerary}/archive', [ItineraryController::class, 'archive'])->name('itineraries.archive');

Route::get('/available-resources', [ItineraryController::class, 'availableResources'])
    ->name('available.resources');

// Home redirects to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Show login form
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// // Handle login POST
// Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Show login form
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Handle login POST
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
// Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// // Show reset password form
// Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
//     ->middleware('guest')
//     ->name('password.reset');

// // Handle reset password form submission
// Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
//     ->middleware('guest')
//     ->name('password.update');

// Forgot password request form
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');

// Reset password form (from email link)
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');







<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ItineraryController;
use App\Http\Controllers\Admin\TripTicketController;

Route::get('/', function () {
    return view('welcome');
});

// Admin & Driver Dashboards (protected by auth + verified)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/driver/dashboard', function () {
        return view('driver.dashboard');
    })->name('driver.dashboard');
});

// Profile routes (only authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Vehicles
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::get('/vehicles/{vehicle}/maintenance', [VehicleController::class, 'maintenance'])->name('vehicles.maintenance');
    Route::get('/vehicles/{vehicle}/travel-records/pdf', [VehicleController::class, 'generateTravelRecordsPDF'])->name('vehicles.travel_records.pdf');

    // Itineraries
    Route::get('/itineraries', [ItineraryController::class, 'index'])->name('itineraries.index');
    Route::get('/itineraries/{id}/view-pdf', [ItineraryController::class, 'viewPdf'])->name('itineraries.viewPdf');
    Route::get('/itineraries/{id}/download-pdf', [ItineraryController::class, 'downloadPdf'])->name('itineraries.downloadPdf');
    Route::get('/itineraries/{id}/excel-template', [ItineraryController::class, 'downloadExcelTemplate'])->name('itineraries.excelTemplate');

    // ✅ Fixed PDF download route
    // Remove the extra /admin prefix here, because the group already has 'admin' prefix
    Route::get('/itineraries/{id}/pdf', [ItineraryController::class, 'downloadAsPdf'])->name('itineraries.downloadAsPdf');
    Route::get('/trip-ticket/{id}/download-pdf', [TripTicketController::class, 'downloadTripTicketPdf'])->name('trip-ticket.download-pdf');



});


// Import Breeze authentication routes (login, logout, etc.)
require __DIR__.'/auth.php';

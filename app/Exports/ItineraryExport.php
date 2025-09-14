<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Carbon\Carbon;

class ItineraryPdfController extends Controller
{
    /**
     * Download a single itinerary as PDF using Excel template + LibreOffice
     */
    public function downloadAsPdf($id)
    {
        // Load itinerary + driver + vehicle
        $itinerary = Itinerary::with(['driver', 'vehicle'])->findOrFail($id);

        // === Load Excel template ===
        $templatePath = public_path('templates/itinerary_template.xlsx');
        if (!file_exists($templatePath)) {
            return response()->json(['error' => 'Template file not found.'], 500);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // === Driver details ===
        $driverName      = $itinerary->driver->first_name . ' ' . $itinerary->driver->last_name;
        $position        = $itinerary->driver->position;
        $officialStation = $itinerary->driver->official_station;

        // === Vehicle details ===
        $vehicleType   = '';
        $vehiclePlate  = '';
        $vehicleBrand  = '';
        $vehicleModel  = '';

        if ($itinerary->vehicle) {
            $vehicleType  = $itinerary->vehicle->type;
            $vehiclePlate = $itinerary->vehicle->plate_number;
            $vehicleBrand = $itinerary->vehicle->brand;
            $vehicleModel = $itinerary->vehicle->model;
        }

        // === Format dates ===
        $dateFrom = Carbon::parse($itinerary->date_from)->format('F d, Y');
        $dateTo   = $itinerary->date_to ? Carbon::parse($itinerary->date_to)->format('F d, Y') : null;

        // === Fill in data from the database ===
        $sheet->setCellValue('C9', $driverName);                         // Driver Name
        $sheet->setCellValue('C10', $itinerary->purpose);                // Purpose
        $sheet->setCellValue('G11', $itinerary->destination);            // Destination
        $sheet->setCellValue('E23', $driverName);                        // Official Employee (Driver name)
        $sheet->setCellValue('E24', $position);                          // Position
        $sheet->setCellValue('E25', $officialStation);                   // Official Station
        $sheet->setCellValue('E26', $itinerary->purpose);                // Purpose again

        // === Updated placements ===
        $sheet->setCellValue('B33', $dateFrom);                          // Date From
        if ($dateTo && $dateTo !== $dateFrom) {
            $sheet->setCellValue('B35', $dateTo);                        // Date To
        } else {
            $sheet->setCellValue('B35', '');                             // Leave blank if same date
        }

        $sheet->setCellValue('D31', $itinerary->destination);            // Destination
        $sheet->setCellValue('G31', $itinerary->departure_time);         // Departure Time
        $sheet->setCellValue('I31', $vehicleType);                       // Vehicle Type
        $sheet->setCellValue('I34', $vehicleBrand . ' ' . $vehicleModel);// Brand + Model
        $sheet->setCellValue('I35', $vehiclePlate);                      // Plate Number

        // Driver name also at I41
        $sheet->setCellValue('I41', $driverName);

        // === Save temporary Excel file ===
        $excelTemp = tempnam(sys_get_temp_dir(), 'itinerary_') . '.xlsx';
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($excelTemp);

        // === Convert Excel to PDF using LibreOffice ===
        $pdfTempDir = sys_get_temp_dir();
        $command = '"' . 'C:\\Program Files\\LibreOffice\\program\\soffice.exe' . '" --headless --convert-to pdf --outdir ' . escapeshellarg($pdfTempDir) . ' ' . escapeshellarg($excelTemp);

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return response()->json([
                'error' => 'PDF conversion failed. Make sure LibreOffice is installed and the path is correct.',
                'output' => $output
            ], 500);
        }

        // LibreOffice names PDF same as Excel base name
        $pdfFile = $pdfTempDir . '/' . pathinfo($excelTemp, PATHINFO_FILENAME) . '.pdf';

        if (!file_exists($pdfFile)) {
            return response()->json(['error' => 'PDF file not generated.'], 500);
        }

        // === Download PDF ===
        return response()->download($pdfFile, "itinerary_$id.pdf", [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend(true);
    }
}

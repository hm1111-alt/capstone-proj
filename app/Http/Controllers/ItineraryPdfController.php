<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class ItineraryPdfController extends Controller
{
    /**
     * Open itinerary as PDF using Excel template + LibreOffice
     */
    public function downloadAsPdf($id)
    {
        // Load itinerary with driver & vehicle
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
        $vehicleType   = $itinerary->vehicle->type ?? '';
        $vehiclePlate  = $itinerary->vehicle->plate_number ?? '';
        $vehicleBrand  = $itinerary->vehicle->brand ?? '';
        $vehicleModel  = $itinerary->vehicle->model ?? '';

        // === Format dates ===
 // === Format dates ===
$dateFrom = Carbon::parse($itinerary->date_from)->format('F d, Y');
$dateTo   = $itinerary->date_to ? Carbon::parse($itinerary->date_to)->format('F d, Y') : null;

// === Build the display value with newline ===
$dateDisplay = $dateTo && $dateFrom !== $dateTo
    ? $dateFrom . " -\n" . $dateTo   // two lines in same cell
    : $dateFrom;

// === Write into B33 ===
$sheet->setCellValue('B33', $dateDisplay);

// === Enable wrap text so the newline shows ===
$sheet->getStyle('B33')->getAlignment()->setWrapText(true);

// (optional) adjust row height for 2 lines
$sheet->getRowDimension(33)->setRowHeight(28);

        // === Fill Excel cells ===
        $sheet->setCellValue('C9', $driverName);                 
        $sheet->setCellValue('C10', $itinerary->purpose);        
        $sheet->setCellValue('G11', $itinerary->destination);    
        $sheet->setCellValue('E23', $driverName);                
        $sheet->setCellValue('E24', $position);                  
        $sheet->setCellValue('E25', $officialStation);           
        $sheet->setCellValue('E26', $itinerary->purpose);        

        $sheet->setCellValue('B33', $dateDisplay);               
        $sheet->setCellValue('D31', $itinerary->destination);    
        $sheet->setCellValue('G31', $itinerary->departure_time); 
        $sheet->setCellValue('I31', $vehicleType);               
        $sheet->setCellValue('I34', $vehicleBrand . ' ' . $vehicleModel); 
        $sheet->setCellValue('I35', $vehiclePlate);              
        $sheet->setCellValue('I41', $driverName);                

        // === Save Excel temporarily ===
        $excelTemp = tempnam(sys_get_temp_dir(), 'itinerary_') . '.xlsx';
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($excelTemp);

        // === Convert Excel → PDF with LibreOffice ===
        $pdfTempDir = sys_get_temp_dir();
        $command = '"' . 'C:\\Program Files\\LibreOffice\\program\\soffice.exe' . '" --headless --convert-to pdf --outdir ' 
            . escapeshellarg($pdfTempDir) . ' ' . escapeshellarg($excelTemp);

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return response()->json([
                'error' => 'PDF conversion failed. Check LibreOffice installation & path.',
                'output' => $output
            ], 500);
        }

        // Find generated PDF
        $pdfFile = $pdfTempDir . '/' . pathinfo($excelTemp, PATHINFO_FILENAME) . '.pdf';

        if (!file_exists($pdfFile)) {
            return response()->json(['error' => 'PDF file not generated.'], 500);
        }

        // === Open in browser instead of download ===
        return response()->file($pdfFile, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function downloadMultiplePdf(Request $request)
{
    $ids = $request->query('ids'); // e.g., "1,2,3"
    if (!$ids) {
        return redirect()->back()->with('error', 'No itineraries selected.');
    }

    $idsArray = explode(',', $ids);
    $itineraries = Itinerary::whereIn('id', $idsArray)->get();

    // 1. Create a temporary Excel file (LibreOffice can convert to PDF)
    $excelFile = storage_path('app/temp_combined_itineraries.xlsx');

    // pseudo-code for filling Excel template
    // foreach $itineraries as $i => fill each sheet or page
    // using PhpSpreadsheet or your existing Excel template logic

    // 2. Convert Excel to PDF using LibreOffice CLI
    $pdfFile = storage_path('app/temp_combined_itineraries.pdf');
    exec("libreoffice --headless --convert-to pdf --outdir " . storage_path('app') . " " . $excelFile);

    // 3. Return PDF as download
    return response()->download($pdfFile)->deleteFileAfterSend(true);
}
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ItineraryController extends Controller
{
    public function downloadAsPdf($id)
    {
        $itinerary = Itinerary::findOrFail($id);

        // === Load Excel template ===
        $templatePath = public_path('templates/itinerary_template.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // === Fill in data ===
        $sheet->setCellValue('C9', $itinerary->name);
        $sheet->setCellValue('C10', $itinerary->purpose_of_travel);
        $sheet->setCellValue('G11', $itinerary->destination);
        $sheet->setCellValue('E23', $itinerary->name);
        $sheet->setCellValue('E24', $itinerary->position);
        $sheet->setCellValue('E25', $itinerary->official_station);
        $sheet->setCellValue('E26', $itinerary->purpose_of_travel);
        $sheet->setCellValue('B34', $itinerary->date);
        $sheet->setCellValue('D34', $itinerary->destination);
        $sheet->setCellValue('G34', $itinerary->departure_time);
        $sheet->setCellValue('I34', $itinerary->means_of_transportation);

        // === Save temporary Excel file ===
        $excelTemp = tempnam(sys_get_temp_dir(), 'itinerary_') . '.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($excelTemp);

        // === Convert Excel to PDF using LibreOffice ===
        $pdfTempDir = sys_get_temp_dir();
        $command = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe" --headless --convert-to pdf --outdir ' . $pdfTempDir . " $excelTemp";

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return response()->json(['error' => 'PDF conversion failed.'], 500);
        }

        // LibreOffice names PDF same as Excel base name
        $pdfFile = $pdfTempDir . '/' . pathinfo($excelTemp, PATHINFO_FILENAME) . '.pdf';

        // === Download PDF ===
        return response()->download($pdfFile)->deleteFileAfterSend(true);
    }
}

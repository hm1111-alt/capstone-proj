<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;

class ItineraryExportController extends Controller
{
    public function exportPdf()
    {
        // 1. Load template
        $spreadsheet = IOFactory::load(public_path('templates/itinerary_template.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();

        // 2. Fetch itineraries
        $itineraries = Itinerary::all();

        // 3. Fill Excel starting from row 2
        $row = 2;
        foreach ($itineraries as $index => $itinerary) {
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $itinerary->name);
            $sheet->setCellValue("C{$row}", $itinerary->position);
            $sheet->setCellValue("D{$row}", $itinerary->official_station);
            $sheet->setCellValue("E{$row}", $itinerary->purpose_of_travel);
            $sheet->setCellValue("F{$row}", $itinerary->date);
            $sheet->setCellValue("G{$row}", $itinerary->destination);
            $sheet->setCellValue("H{$row}", $itinerary->departure_time);
            $sheet->setCellValue("I{$row}", $itinerary->means_of_transportation);
            $row++;
        }

        // 4. Save Excel temporarily
        $tempExcel = storage_path('app/public/itinerary_export.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempExcel);

        // 5. Convert Excel -> HTML -> PDF
        $reader = IOFactory::createReader('Html');
        $spreadsheetHtml = IOFactory::load($tempExcel);
        $htmlWriter = IOFactory::createWriter($spreadsheetHtml, 'Html');

        ob_start();
        $htmlWriter->save('php://output');
        $html = ob_get_clean();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);

        // 6. Return downloadable PDF
        return response($mpdf->Output('itineraries.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="itineraries.pdf"');
    }
}

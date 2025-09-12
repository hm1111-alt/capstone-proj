<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TripTicket;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Process\Process;

class TripTicketController extends Controller
{
    public function downloadTripTicketPdf($id)
    {
        try {
            // Get specific Trip Ticket by ID
            $ticket = TripTicket::findOrFail($id);

            // Load Excel template from public/templates
            $templatePath = public_path('templates/trip_ticket.xlsx');
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Fill specific cells with ticket data
            $sheet->setCellValue("B9", $ticket->time_departure);
            $sheet->setCellValue("B10", $ticket->date_from);
            $sheet->setCellValue("B11", $ticket->date_to);
            $sheet->setCellValue("D10", $ticket->emp_name);
            $sheet->setCellValue("H9", $ticket->trip_ticket_no);
            $sheet->setCellValue("A14", $ticket->emp_name);
            $sheet->setCellValue("B16", $ticket->destination);
            $sheet->setCellValue("B18", $ticket->purpose_of_travel);
            $sheet->setCellValue("C21", $ticket->vehicle);
            $sheet->setCellValue("C22", $ticket->plate_no);
            $sheet->setCellValue("C23", $ticket->driver_name);
            $sheet->setCellValue("D25", $ticket->time_departure);
            $sheet->setCellValue("H25", $ticket->date_departure);
            $sheet->setCellValue("A30", $ticket->date_departure);
            $sheet->setCellValue("C30", $ticket->time_departure);
            $sheet->setCellValue("D30", $ticket->destination);
            $sheet->setCellValue("G40", $ticket->driver_name);
            $sheet->setCellValue("G49", $ticket->emp_name);

            // Save filled Excel to storage
            $excelPath = storage_path("app/public/trip_ticket_{$ticket->id}.xlsx");
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($excelPath);

            // Convert Excel to PDF using LibreOffice
            $pdfPath = storage_path("app/public/trip_ticket_{$ticket->id}.pdf");
            $process = new Process([
                'C:\Program Files\LibreOffice\program\soffice.exe', // Path to LibreOffice
                '--headless',
                '--convert-to', 'pdf',
                '--outdir', storage_path('app/public'),
                $excelPath
            ]);

            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception("LibreOffice conversion failed: " . $process->getErrorOutput());
            }

            return response()->download($pdfPath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

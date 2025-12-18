<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateReportJob;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function generateReport(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $report = Report::create(['title' => $validated['title'], 'report_link' => '']);

        GenerateReportJob::dispatch(
            $validated['title'],
            $validated['start_date'],
            $validated['end_date'],
            $report->id
        );

        return response()->json(['message' => 'Reporte en proceso de generación'], 202);
    }

    public function getReport($reportId)
    {
        $report = Report::find($reportId);

        if (!$report) {
            return response()->json(['message' => 'Reporte no encontrado'], 404);
        }

        if (empty($report->report_link)) {
            return response()->json(['message' => 'El reporte aún está siendo generado'], 202);
        }

        if (!Storage::exists($report->report_link)) {
            return response()->json(['message' => 'El archivo del reporte no existe'], 404);
        }

        return response()->download(Storage::path($report->report_link), $report->title . '.xlsx');
    }

    public function listReports()
    {
        $reports = Report::orderBy('created_at', 'desc')->get()->map(function ($report) {
            return [
                'id' => $report->id,
                'title' => $report->title,
                'created_at' => $report->created_at->format('Y-m-d H:i:s'),
                'status' => empty($report->report_link) ? 'processing' : 'completed',
            ];
        });

        return response()->json(['reports' => $reports]);
    }
}

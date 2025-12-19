<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get date range from request or default to last 30 days
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Build query
        $query = ClickLog::with('landingPage.client')
            ->whereBetween('clicked_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Filter for clients
        if ($user->isClient()) {
            $query->whereHas('landingPage', function ($q) use ($user) {
                $q->where('client_id', $user->client_id);
            });
        }

        $logs = $query->latest('clicked_at')->paginate(50);

        return view('reports.index', compact('logs', 'startDate', 'endDate'));
    }

    public function export(Request $request)
    {
        $user = auth()->user();
        
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Build query
        $query = ClickLog::with('landingPage.client')
            ->whereBetween('clicked_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Filter for clients
        if ($user->isClient()) {
            $query->whereHas('landingPage', function ($q) use ($user) {
                $q->where('client_id', $user->client_id);
            });
        }

        $logs = $query->latest('clicked_at')->get();

        // Generate CSV
        $filename = 'click_logs_' . $startDate . '_to_' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, ['Date/Time', 'Page Code', 'Page Name', 'Client', 'IP Address', 'User Agent']);

            // CSV Rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->clicked_at->format('Y-m-d H:i:s'),
                    $log->page_code,
                    $log->landingPage ? $log->landingPage->name : '-',
                    $log->landingPage && $log->landingPage->client ? $log->landingPage->client->name : '-',
                    $log->ip_address,
                    $log->user_agent,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

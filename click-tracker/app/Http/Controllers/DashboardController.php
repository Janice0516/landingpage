<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use App\Models\Client;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Base Queries
        $clickLogsQuery = ClickLog::query();
        $landingPagesQuery = LandingPage::query();

        // Filter for Clients
        if ($user->isClient()) {
            $landingPagesQuery->where('client_id', $user->client_id);
            $clickLogsQuery->whereHas('landingPage', function ($q) use ($user) {
                $q->where('client_id', $user->client_id);
            });
        }

        // Summary Stats
        $totalClicks = $clickLogsQuery->count();
        $todayClicks = $clickLogsQuery->whereDate('clicked_at', today())->count();
        $totalPages = $landingPagesQuery->count();
        
        // Active Clients (Admin Only)
        $activeClients = $user->isAdmin() ? Client::where('status', 'active')->count() : 0;

        // Recent Logs
        $recentLogs = (clone $clickLogsQuery)->with('landingPage.client')
            ->latest('clicked_at')
            ->take(10)
            ->get();

        // Top Pages (Last 30 Days)
        $topPages = (clone $clickLogsQuery)->select('page_code', DB::raw('count(*) as total'))
            ->where('clicked_at', '>=', now()->subDays(30))
            ->groupBy('page_code')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function ($log) {
                $page = LandingPage::where('page_code', $log->page_code)->first();
                return [
                    'name' => $page ? $page->name : $log->page_code,
                    'total' => $log->total
                ];
            });

        return view('dashboard', compact('totalClicks', 'todayClicks', 'activeClients', 'totalPages', 'recentLogs', 'topPages'));
    }
}

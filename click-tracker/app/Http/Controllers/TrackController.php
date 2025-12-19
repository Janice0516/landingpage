<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function record(Request $request)
    {
        // Validate request (optional but recommended)
        // We use 'input' to support both JSON body and Form data
        $pageId = $request->input('page_id');

        if ($pageId) {
            ClickLog::create([
                'page_code' => $pageId,
                'ip_address' => $request->header('CF-Connecting-IP') ?? $request->ip(),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->header('referer'),
                'clicked_at' => now(),
            ]);
        }

        // Return 204 No Content as sendBeacon ignores response
        return response()->noContent();
    }
}

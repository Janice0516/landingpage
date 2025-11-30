<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\LandingPage;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $query = LandingPage::with('client')->withCount('clickLogs')->latest();

        if ($user->isClient()) {
            $query->where('client_id', $user->client_id);
            $clients = collect([$user->client]); // Client can only see themselves
        } else {
            $clients = Client::where('status', 'active')->get();
        }

        $pages = $query->get();
        return view('pages.index', compact('pages', 'clients'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'page_code' => 'required|string|unique:landing_pages,page_code',
            'target_url' => 'nullable|url'
        ]);

        // Security Check: Clients cannot create pages for others
        if ($user->isClient() && $request->client_id != $user->client_id) {
            abort(403);
        }

        LandingPage::create($request->all());
        return back()->with('success', 'Landing Page created successfully.');
    }

    public function destroy(LandingPage $page)
    {
        $user = auth()->user();

        // Security Check
        if ($user->isClient() && $page->client_id != $user->client_id) {
            abort(403);
        }

        $page->delete();
        return back()->with('success', 'Landing Page deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount('landingPages')->latest()->get();

        return view('clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Client::create($request->only('name'));

        return back()->with('success', __('Client created successfully.'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate(['name' => 'required|string|max:255', 'status' => 'required|in:active,suspended']);
        $client->update($request->only('name', 'status'));

        return back()->with('success', __('Client updated successfully.'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('client')->latest()->get();
        $clients = Client::where('status', 'active')->get();

        return view('users.index', compact('users', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,client',
            'client_id' => 'required_if:role,client|nullable|exists:clients,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'client_id' => $request->role === 'client' ? $request->client_id : null,
        ]);

        return back()->with('success', __('User created successfully.'));
    }

    public function edit(User $user)
    {
        $clients = Client::where('status', 'active')->get();
        return view('users.edit', compact('user', 'clients'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:admin,client',
            'client_id' => 'required_if:role,client|nullable|exists:clients,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'client_id' => $request->role === 'client' ? $request->client_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', __('User updated successfully.'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', __('You cannot delete yourself.'));
        }
        $user->delete();

        return back()->with('success', __('User deleted.'));
    }
}

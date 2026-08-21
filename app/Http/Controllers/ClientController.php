<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ClientController extends Controller
{
    
    public function index()
    {
        $clients = User::where('role', 'client')
            ->with('projetsClient')
            ->get();

        return view('clients.index', compact('clients'));
    }


    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $client = new User();

        $client->name = $request->name;
        $client->email = $request->email;
        $client->telephone = $request->telephone;
        $client->adresse = $request->adresse;
        $client->password = Hash::make($request->password);
        $client->role = 'client';

        $client->save();

        return redirect('/clients');
    }

    public function edit($id)
    {
        $client = User::where('role', 'client')
            ->findOrFail($id);

        return view('clients.edit', compact('client'));
    }


    public function update(Request $request, $id)
    {
        $client = User::where('role', 'client')
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $client->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        
        $client->name = $request->name;

    
        $client->email = $request->email;

        $client->telephone = $request->telephone;

        $client->adresse = $request->adresse;

        if ($request->filled('password')) {
            $client->password = Hash::make($request->password);
        }

        $client->save();

        return redirect('/clients');
    }


    public function destroy($id)
    {
        $client = User::where('role', 'client')
            ->findOrFail($id);

        $client->delete();

        return redirect('/clients');
    }
}
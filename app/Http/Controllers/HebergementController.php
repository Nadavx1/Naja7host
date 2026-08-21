<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hebergement;

class HebergementController extends Controller
{
    public function index()
    {
        $hebergements = Hebergement::all();

        return view('hebergements.index', compact('hebergements'));
    }

    public function create()
    {
        return view('hebergements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'RAM' => 'required|integer',
            'CPU' => 'required|integer',
            'stockage' => 'required|integer',
            'statut' => 'required|string|max:50',
        ]);

        Hebergement::create([
            'type' => $request->type,
            'RAM' => $request->RAM,
            'CPU' => $request->CPU,
            'stockage' => $request->stockage,
            'statut' => $request->statut,
        ]);

        return redirect('/hebergements');
    }

    public function edit($id)
    {
        $hebergement = Hebergement::findOrFail($id);

        return view('hebergements.edit', compact('hebergement'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'RAM' => 'required|integer',
            'CPU' => 'required|integer',
            'stockage' => 'required|integer',
            'statut' => 'required|string|max:50',
        ]);

        $hebergement = Hebergement::findOrFail($id);

        $hebergement->update([
            'type' => $request->type,
            'RAM' => $request->RAM,
            'CPU' => $request->CPU,
            'stockage' => $request->stockage,
            'statut' => $request->statut,
        ]);

        return redirect('/hebergements');
    }

    public function suspendre($id)
    {
        $hebergement = Hebergement::findOrFail($id);

        $hebergement->statut = 'suspendu';

        $hebergement->save();

        return redirect('/hebergements');
    }

    public function activer($id)
    {
        $hebergement = Hebergement::findOrFail($id);

        $hebergement->statut = 'actif';

        $hebergement->save();

        return redirect('/hebergements');
    }

    public function destroy($id)
    {
        $hebergement = Hebergement::findOrFail($id);

        $hebergement->delete();

        return redirect('/hebergements');
    }
}
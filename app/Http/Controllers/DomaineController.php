<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domaine;

class DomaineController extends Controller
{
    public function index()
    {
        $domaines = Domaine::all();

        return view('domaines.index', compact('domaines'));
    }

    public function create()
    {
        return view('domaines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'extension' => 'required|string|max:50',
            'date_expiration' => 'required|date',
            'statut' => 'required|string|max:50',
        ]);

        Domaine::create([
            'nom' => $request->nom,
            'extension' => $request->extension,
            'date_expiration' => $request->date_expiration,
            'statut' => $request->statut,
        ]);

        return redirect('/domaines');
    }

    public function edit($id)
    {
        $domaine = Domaine::findOrFail($id);

        return view('domaines.edit', compact('domaine'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'extension' => 'required|string|max:50',
            'date_expiration' => 'required|date',
            'statut' => 'required|string|max:50',
        ]);

        $domaine = Domaine::findOrFail($id);

        $domaine->update([
            'nom' => $request->nom,
            'extension' => $request->extension,
            'date_expiration' => $request->date_expiration,
            'statut' => $request->statut,
        ]);

        return redirect('/domaines');
    }

    public function renouveler($id)
    {
        $domaine = Domaine::findOrFail($id);

        $domaine->date_expiration = date(
            'Y-m-d',
            strtotime($domaine->date_expiration . ' +1 year')
        );

        $domaine->statut = 'actif';

        $domaine->save();

        return redirect('/domaines');
    }

    public function destroy($id)
    {
        $domaine = Domaine::findOrFail($id);

        $domaine->delete();

        return redirect('/domaines');
    }
}

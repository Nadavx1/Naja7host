<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Projet;
use App\Models\User;
use App\Models\Domaine;
use App\Models\Hebergement;
use App\Models\HistoriqueProgression;

class ProjetController extends Controller
{
   

    public function index()
    {
        $projets = Projet::with([
            'client',
            'domaine',
            'hebergement'
        ])->get();

        return view('projets.index', compact('projets'));
    }


    
    public function create()
    {
      
        $clients = User::where('role', 'client')->get();

    
        $domaines = Domaine::all();

    
        $hebergements = Hebergement::all();

        return view(
            'projets.create',
            compact(
                'clients',
                'domaines',
                'hebergements'
            )
        );
    }



    public function store(Request $request)
    {
        $request->validate([

            'nom' => 'required|string|max:255',

            'description' => 'nullable|string',

            'statut' => 'required|string',

            'date_debut' => 'nullable|date',

            'date_fin' => 'nullable|date',

            'client_id' => 'required|exists:users,id',

            'domaine_id' => 'required|exists:domaines,id',

            'hebergement_id' => 'required|exists:hebergements,id',

        ]);


        $projet = new Projet();



        $projet->nom = $request->nom;

        $projet->description = $request->description;

        $projet->statut = $request->statut;

        $projet->date_debut = $request->date_debut;

        $projet->date_fin = $request->date_fin;


        $projet->client_id = $request->client_id;


        $projet->domaine_id = $request->domaine_id;


        $projet->hebergement_id = $request->hebergement_id;


        $projet->etude_faisabilite = false;

        $projet->etude_statut = 'en_attente';


        $projet->progression = 0;


        $projet->save();


        return redirect('/projets');
    }



    public function edit($id)
    {
        $projet = Projet::findOrFail($id);


        $clients = User::where('role', 'client')->get();


        $domaines = Domaine::all();

        $hebergements = Hebergement::all();


        return view(
            'projets.edit',
            compact(
                'projet',
                'clients',
                'domaines',
                'hebergements'
            )
        );
    }


    public function update(Request $request, $id)
    {
        $request->validate([

            'nom' => 'required|string|max:255',

            'description' => 'nullable|string',

            'statut' => 'required|string',

            'date_debut' => 'nullable|date',

            'date_fin' => 'nullable|date',

            'client_id' => 'required|exists:users,id',

            'domaine_id' => 'required|exists:domaines,id',

            'hebergement_id' => 'required|exists:hebergements,id',

        ]);


        $projet = Projet::findOrFail($id);


        $projet->nom = $request->nom;

        $projet->description = $request->description;

        $projet->statut = $request->statut;

        $projet->date_debut = $request->date_debut;

        $projet->date_fin = $request->date_fin;


        $projet->client_id = $request->client_id;


        $projet->domaine_id = $request->domaine_id;


        $projet->hebergement_id = $request->hebergement_id;


        $projet->save();


        return redirect('/projets');
    }


    
    public function validerEtude($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {

            abort(403);
        }


        $projet = Projet::findOrFail($id);


        $projet->etude_faisabilite = true;

        $projet->etude_statut = 'validee';


        $projet->save();


        return redirect('/projets');
    }



    public function refuserEtude($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {

            abort(403);
        }


        $projet = Projet::findOrFail($id);


        $projet->etude_faisabilite = false;

        $projet->etude_statut = 'refusee';


        $projet->save();


        return redirect('/projets');
    }



    public function updateProgression(Request $request, $id)
    {
        $request->validate([

            'progression' => 'required|integer|min:0|max:100',

        ]);


        $projet = Projet::findOrFail($id);


        $ancienneProgression = $projet->progression;

        $nouvelleProgression = $request->progression;


        $projet->progression = $nouvelleProgression;

        $projet->save();

        HistoriqueProgression::create([

            'projet_id' => $projet->id,

            'user_id' => Auth::id(),

            'ancienne_progression' => $ancienneProgression,

            'nouvelle_progression' => $nouvelleProgression,

        ]);


        return redirect('/projets');
    }




    public function destroy($id)
    {
        $projet = Projet::findOrFail($id);

        $projet->delete();

        return redirect('/projets');
    }
}

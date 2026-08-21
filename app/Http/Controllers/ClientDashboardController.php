<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Projet;
use App\Models\Domaine;
use App\Models\Hebergement;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = Auth::user();

        $projets = Projet::where('client_id', $client->id)->get();

        $domaines = Domaine::where('client_id', $client->id)->get();

        $hebergements = Hebergement::where('client_id', $client->id)->get();

        return view('client.dashboard', compact(
            'client',
            'projets',
            'domaines',
            'hebergements'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\HistoriqueProgression;

class HistoriqueProgressionController extends Controller
{
    public function index($projetId)
    {
        $projet = Projet::findOrFail($projetId);

        $historiques = HistoriqueProgression::where('projet_id', $projetId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('projets.historique', compact('projet', 'historiques'));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commentaire;

class CommentaireController extends Controller
{
    public function index()
    {
        $commentaires = Commentaire::with(['projet', 'user'])->get();

        return view('commentaires.index', compact('commentaires'));
    }

    public function create()
    {
        if (auth()->user()->role === 'client') {
            abort(403);
        }

        return view('commentaires.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'client') {
            abort(403);
        }

        $request->validate([
            'projet_id' => 'required|exists:projets,id',
            'user_id' => 'required|exists:users,id',
            'contenu' => 'required|string',
        ]);

        Commentaire::create([
            'projet_id' => $request->projet_id,
            'user_id' => $request->user_id,
            'contenu' => $request->contenu,
        ]);

        return redirect('/commentaires');
    }

    public function edit($id)
    {
        if (auth()->user()->role === 'client') {
            abort(403);
        }

        $commentaire = Commentaire::findOrFail($id);

        return view('commentaires.edit', compact('commentaire'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'client') {
            abort(403);
        }

        $request->validate([
            'contenu' => 'required|string',
        ]);

        $commentaire = Commentaire::findOrFail($id);

        $commentaire->update([
            'contenu' => $request->contenu,
        ]);

        return redirect('/commentaires');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $commentaire = Commentaire::findOrFail($id);

        $commentaire->delete();

        return redirect('/commentaires');
    }
}
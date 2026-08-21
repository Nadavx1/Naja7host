<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\User;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AFFICHER LES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Vérifier si un utilisateur est connecté
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // CLIENT
        // Le client voit uniquement ses propres notifications
        if ($user->role === 'client') {

            $notifications = Notification::where('user_id', $user->id)
                ->orderBy('dateEnvoi', 'desc')
                ->get();

            return view('notifications.index', compact('notifications'));
        }

        // ADMIN
        // L'admin retourne directement au dashboard
        if ($user->role === 'admin') {
            return redirect('/dashboard');
        }

        // EMPLOYE
        return redirect('/dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE POUR ENVOYER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Seul l'admin peut envoyer une notification
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Afficher uniquement les clients
        $users = User::where('role', 'client')->get();

        return view('notifications.create', compact('users'));
    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // Seul l'admin peut envoyer
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        // Vérifier que le destinataire est bien un client
        $client = User::where('id', $request->user_id)
            ->where('role', 'client')
            ->first();

        if (!$client) {
            abort(403);
        }

        Notification::create([
            'user_id' => $client->id,
            'message' => $request->message,
            'dateEnvoi' => now(),
            'lu' => false,
        ]);

        // Après l'envoi, retour au dashboard admin
        return redirect('/dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | MARQUER COMME LUE
    |--------------------------------------------------------------------------
    */

    public function marquerCommeLue($id)
    {
        // Vérifier la connexion
        if (!auth()->check()) {
            return redirect('/login');
        }

        $notification = Notification::findOrFail($id);

        // Vérifier que la notification appartient
        // à l'utilisateur connecté
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->lu = true;
        $notification->save();

        return redirect('/notifications');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Commentaire;
use App\Models\Domaine;
use App\Models\Hebergement;

class Projet extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'statut',
        'date_debut',
        'date_fin',
        'employe_id',
        'client_id',
        'domaine_id',
        'hebergement_id',
        'progression',
        'etude_faisabilite',
    ];

    public function employe()
    {
        return $this->belongsTo(User::class, 'employe_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function domaine()
    {
        return $this->belongsTo(Domaine::class, 'domaine_id');
    }

    public function hebergement()
    {
        return $this->belongsTo(Hebergement::class, 'hebergement_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }
}

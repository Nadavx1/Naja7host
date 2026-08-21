<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueProgression extends Model
{
    protected $table = 'historique_progressions';

    protected $fillable = [
        'projet_id',
        'user_id',
        'ancienne_progression',
        'nouvelle_progression',
    ];
}
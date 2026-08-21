<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Hebergement extends Model
{
    protected $fillable = [
        'type',
        'RAM',
        'CPU',
        'stockage',
        'statut',
        'client_id',
    ];

    // Hébergement appartient à un client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Domaine extends Model
{
    protected $fillable = [
        'nom',
        'extension',
        'date_expiration',
        'statut',
        'client_id',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
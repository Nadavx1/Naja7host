<?php

namespace App\Models;

use App\Models\Projet;
use App\Models\Domaine;
use App\Models\Hebergement;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'adresse',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function projetsEmploye()
    {
        return $this->hasMany(Projet::class, 'employe_id');
    }

    public function projetsClient()
    {
        return $this->hasMany(Projet::class, 'client_id');
    }

    // Domaines du client
    public function domaines()
    {
        return $this->hasMany(Domaine::class, 'client_id');
    }

    // Hébergements du client
    public function hebergements()
    {
        return $this->hasMany(Hebergement::class, 'client_id');
    }
}
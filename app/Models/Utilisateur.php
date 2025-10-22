<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'sexe',
        'mot_de_passe',
        'date_inscription',
        'date_naissance',
        'statut',
        'photo',
        'id_role',
        'id_langue',
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    /**
     * IMPORTANT : Spécifie à Laravel quel champ utiliser comme mot de passe
     */
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    /**
     * Spécifie le champ email pour la réinitialisation de mot de passe
     */
    public function getEmailForPasswordReset()
    {
        return $this->email;
    }

    /**
     * Nom de la colonne remember token
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}
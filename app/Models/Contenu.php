<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenu extends Model
{
    use HasFactory;
    protected $fillable = [
        'titre',
        'texte',
        'statut',
        'parent_id',
        'date_validation',
        'date_creation',
        'id_moderateur',
        'id_auteur',
        'id_region',
        'id_langue',
        'id_type',
    ];
}

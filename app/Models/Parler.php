<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parler extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_region',
        'id_langue',
    ];
}

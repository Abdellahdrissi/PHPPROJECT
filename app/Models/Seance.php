<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $fillable = [
        'date',
        'heure_debut',
        'duree',
        'professeur_id',
        'groupe_id',
        'salle_id',
        'module_id'
    ];
}

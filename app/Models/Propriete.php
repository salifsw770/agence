<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propriete extends Model
{
    protected $fillable=[
        'titre',
        'description',
        'superfecie' ,
        'chambre',
        'etage',
        'piece',
        'prix',
        'ville',
        'adresse',
        'code_postal',
        'vendu'

    ];
}

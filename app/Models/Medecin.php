<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
        'telephone',
        'email'
    ];

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}



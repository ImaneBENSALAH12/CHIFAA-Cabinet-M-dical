<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;
       protected $table = 'rendez_vous';

    protected $fillable = [
        'date_rdv',
        'heure_rdv',
        'statut',
        'motif',
        'patient_id',
        'medecin_id',
        'secretaire_id'
    ];

    // Relation avec Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Relation avec Medecin
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    // Relation avec Secretaire
    public function secretaire()
    {
        return $this->belongsTo(Secretaire::class);
    }
}


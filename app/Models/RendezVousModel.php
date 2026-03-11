<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVousModel extends Model
{
    use HasFactory;

    protected $table = 'rendezvous';
    protected $primaryKey = 'idrendezvous';
    public $timestamps = false;

 protected $fillable = [
        'idmedecin', 
        'idpatient', 
        'date_rdv', 
        'heure_rdv', 
        'motif', 
        'notes', 
        'statut'
    ];

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'idmedecin', 'idmedecin');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'idpatient', 'idpatient');
    }
}
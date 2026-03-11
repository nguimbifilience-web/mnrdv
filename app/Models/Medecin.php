<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $table = 'medecins';
    
    // AJOUTE CETTE LIGNE
    protected $primaryKey = 'idmedecin'; 

    protected $fillable = ['nom', 'prenom', 'idspecialite', 'telephone', 'email'];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'idspecialite');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    // On force le nom de la table sans accent
    protected $table = 'specialites';
    
    // On précise ta clé primaire
    protected $primaryKey = 'idspecialite';

    // Laravel cherche par défaut created_at et updated_at. 
    // Si tu ne les as pas dans ta table, ajoute cette ligne :
    public $timestamps = false;

    protected $fillable = ['nom'];
}
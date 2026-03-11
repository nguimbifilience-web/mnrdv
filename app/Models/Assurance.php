<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assurance extends Model
{
    protected $table = 'assurances';
    protected $primaryKey = 'idassurance'; // À adapter selon le nom exact dans ta base
    public $timestamps = false;

    protected $fillable = ['nom', 'telephone', 'email'];

    // Relation : Une assurance a plusieurs patients
    public function patients()
    {
        return $this->hasMany(Patient::class, 'idassurance', 'idassurance');
    }
}
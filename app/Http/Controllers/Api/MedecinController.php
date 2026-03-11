<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
public function index()
{
// Le with('specialite') utilise la fonction que nous avons créée dans le Model
return Medecin::with('specialite')->get();
}
}
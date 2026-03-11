<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RendezVousModel;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rendezvous' => RendezVousModel::count(),
            'total_patients'   => Patient::count(),
            'total_medecins'   => Medecin::count(),
            'rdv_par_statut'   => RendezVousModel::select('statut', DB::raw('count(*) as total'))
                                    ->groupBy('statut')
                                    ->get(),
            // Optionnel : rendez-vous prévus aujourd'hui
            'rdv_aujourdhui'   => RendezVousModel::whereDate('date_rdv', date('Y-m-d'))->count(),
        ];

        return response()->json($stats);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RendezVousModel;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    // 1. Lister tous les rendez-vous
    public function index()
    {
        return RendezVousModel::with(['medecin', 'patient'])->get();
    }

    // 2. Afficher UN rendez-vous précis (Route /{id})
    public function show($id)
    {
        $rendezvous = RendezVousModel::with(['medecin', 'patient'])->findOrFail($id);
        return response()->json($rendezvous);
    }

    // 3. Recherche multi-critères
    public function search(Request $request)
    {
        $query = $request->input('query');

        $rendezvous = RendezVousModel::with(['medecin', 'patient'])
            ->whereHas('medecin', function($q) use ($query) {
                $q->where('nom', 'LIKE', "%{$query}%")
                  ->orWhere('prenom', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('patient', function($q) use ($query) {
                $q->where('nom', 'LIKE', "%{$query}%")
                  ->orWhere('prenom', 'LIKE', "%{$query}%");
            })
            ->orWhere('date_rdv', 'LIKE', "%{$query}%")
            ->orWhere('motif', 'LIKE', "%{$query}%")
            ->get();

        return response()->json($rendezvous);
    }

    // 4. Création (Store)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'idmedecin' => 'required|exists:medecins,idmedecin',
            'idpatient' => 'required|exists:patients,idpatient',
            'date_rdv'  => 'required|date',
            'heure_rdv' => 'required',
            'motif'     => 'nullable|string',
            'notes'     => 'nullable|string',
            'statut'    => 'nullable|string'
        ]);

        $rendezvous = RendezVousModel::create($validated);
        return response()->json($rendezvous->load(['medecin', 'patient']), 201);
    }

    // 5. Modification (Update)
    public function update(Request $request, $id)
    {
        $rendezvous = RendezVousModel::findOrFail($id);

        $validated = $request->validate([
            'date_rdv'  => 'nullable|date',
            'heure_rdv' => 'nullable',
            'motif'     => 'nullable|string',
            'notes'     => 'nullable|string',
            'statut'    => 'nullable|string'
        ]);

        $rendezvous->update(array_filter($validated)); // On ne met à jour que ce qui est envoyé
        return response()->json($rendezvous);
    }

    // 6. Suppression (Destroy)
    public function destroy($id)
    {
        $rendezvous = RendezVousModel::findOrFail($id);
        $rendezvous->delete();

        return response()->json(['message' => 'Le rendez-vous a été supprimé avec succès.']);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    public function index()
    {
        return RendezVous::with([
            'patient',
            'medecin',
            'secretaire'
        ])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_rdv' => 'required|date',
            'heure_rdv' => 'required',
            'statut' => 'required',
            'motif' => 'required',

            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'secretaire_id' => 'nullable|exists:secretaires,id'
        ]);

        $rdv = RendezVous::create($request->all());

        return response()->json($rdv, 201);
    }

    public function show($id)
    {
        return RendezVous::with([
            'patient',
            'medecin',
            'secretaire'
        ])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $rdv = RendezVous::findOrFail($id);

        $rdv->update($request->all());

        return response()->json($rdv);
    }

    public function destroy($id)
    {
        $rdv = RendezVous::findOrFail($id);

        $rdv->delete();

        return response()->json([
            'message' => 'Rendez-vous supprimé'
        ]);
    }
}
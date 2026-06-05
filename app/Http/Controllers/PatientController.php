<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Afficher tous les patients
    public function index()
    {
        return Patient::all();
    }

    // Ajouter un patient
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'required',
            'email' => 'required|email',
            'date_naissance' => 'required|date'
        ]);

        $patient = Patient::create($request->all());

        return response()->json($patient, 201);
    }

    // Afficher un patient
    public function show($id)
    {
        return Patient::findOrFail($id);
    }

    // Modifier un patient
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $patient->update($request->all());

        return response()->json($patient);
    }

    // Supprimer un patient
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        $patient->delete();

        return response()->json([
            'message' => 'Patient supprimé'
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
        return Medecin::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'specialite' => 'required',
            'telephone' => 'required',
            'email' => 'required|email'
        ]);

        $medecin = Medecin::create($request->all());

        return response()->json($medecin, 201);
    }

    public function show($id)
    {
        return Medecin::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $medecin = Medecin::findOrFail($id);

        $medecin->update($request->all());

        return response()->json($medecin);
    }

    public function destroy($id)
    {
        $medecin = Medecin::findOrFail($id);

        $medecin->delete();

        return response()->json([
            'message' => 'Médecin supprimé'
        ]);
    }
}
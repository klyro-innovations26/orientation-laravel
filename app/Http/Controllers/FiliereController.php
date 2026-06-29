<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index ()
    {
        
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required'
        ]);

        $filiere = Filiere::create([
            'name' => $request->name,
            'description' => $request->description,
            'department_id' => $request->department_id,
            'section_id' => $request->section_id,
        ]);

        return response()->json($filiere, 201);
    }

    public function update(Request $request, $id)
    {
        $filiere = Filiere::findOrFail($id);

        $filiere->update($request->all());

        return response()->json($filiere);
    }

    public function destroy($id)
    {
        Filiere::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Filière supprimée'
        ]);
    }
}
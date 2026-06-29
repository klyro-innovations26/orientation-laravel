<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index()
    {
        return response()->json(
            Institution::with([
                'faculties.departments.filieres',
                'sections.filieres'
            ])->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'address' => 'required',
            'website' => 'nullable|url',
            'image' => 'nullable|string',
            'highlights' => 'nullable|array',
            'type' => 'required|in:universite,institut',
        ]);

        $institution = Institution::create([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'website' => $request->website,
            'image' => $request->image,
            'highlights' => json_encode($request->highlights),
            'type' => $request->type,
        ]);

        return response()->json([
            'message' => 'Institution créée avec succès',
            'data' => $institution
        ], 201);
    }

    public function show($id)
    {
        $institution = Institution::with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])->findOrFail($id);

        return response()->json($institution);
    }

    public function update(Request $request, $id)
    {
        $institution = Institution::findOrFail($id);

        $institution->update([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'website' => $request->website,
            'image' => $request->image,
            'highlights' => json_encode($request->highlights),
            'type' => $request->type,
        ]);

        return response()->json([
            'message' => 'Institution modifiée avec succès',
            'data' => $institution
        ]);
    }

    public function destroy($id)
    {
        Institution::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Institution supprimée avec succès'
        ]);
    }
}
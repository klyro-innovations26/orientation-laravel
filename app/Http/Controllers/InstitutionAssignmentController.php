<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Section;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionAssignmentController extends Controller
{
   
    public function assignFaculty(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'faculty_id' => 'required|exists:faculties,id',
        ]);

        $institution = Institution::findOrFail($request->institution_id);

        if ($institution->type !== 'universite') {
            return response()->json([
                'message' => 'Cette institution n\'est pas une université.'
            ], 422);
        }

        $institution->faculties()->syncWithoutDetaching([
            $request->faculty_id
        ]);

        return response()->json([
            'message' => 'Faculté assignée avec succès.'
        ]);
    }

   
    public function removeFaculty(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'faculty_id' => 'required|exists:faculties,id',
        ]);

        $institution = Institution::findOrFail($request->institution_id);

        $institution->faculties()->detach(
            $request->faculty_id
        );

        return response()->json([
            'message' => 'Faculté retirée avec succès.'
        ]);
    }

    public function assignSection(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $institution = Institution::findOrFail($request->institution_id);

        if ($institution->type !== 'institut') {
            return response()->json([
                'message' => 'Cette institution n\'est pas un institut.'
            ], 422);
        }

        $institution->sections()->syncWithoutDetaching([
            $request->section_id
        ]);

        return response()->json([
            'message' => 'Section assignée avec succès.'
        ]);
    }

 
    public function removeSection(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $institution = Institution::findOrFail($request->institution_id);

        $institution->sections()->detach(
            $request->section_id
        );

        return response()->json([
            'message' => 'Section retirée avec succès.'
        ]);
    }

   
    public function faculties($institutionId)
    {
        $institution = Institution::with('faculties')
            ->findOrFail($institutionId);

        return response()->json([
            'institution' => $institution->name,
            'faculties' => $institution->faculties
        ]);
    }

  
    public function sections($institutionId)
    {
        $institution = Institution::with('sections')
            ->findOrFail($institutionId);

        return response()->json([
            'institution' => $institution->name,
            'sections' => $institution->sections
        ]);
    }
}
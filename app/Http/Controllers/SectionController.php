<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required',
            'description' => 'required',
            'image' => 'nullable|string'
        ]);

        return response()->json(
            Section::create($request->all()),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        $section->update($request->all());

        return response()->json($section);
    }

    public function destroy($id)
    {
        Section::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Section supprimée'
        ]);
    }
}
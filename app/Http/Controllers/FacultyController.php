<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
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
            Faculty::create($request->all()),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);

        $faculty->update($request->all());

        return response()->json($faculty);
    }

    public function destroy($id)
    {
        Faculty::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Faculté supprimée'
        ]);
    }
}
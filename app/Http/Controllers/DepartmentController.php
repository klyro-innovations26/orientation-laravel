<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'name' => 'required',
            'description' => 'required',
        ]);

        return response()->json(
            Department::create($request->all()),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $department->update($request->all());

        return response()->json($department);
    }

    public function destroy($id)
    {
        Department::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Département supprimé'
        ]);
    }
}
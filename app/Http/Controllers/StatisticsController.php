<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Section;
use App\Models\Filiere;
use App\Models\Department;
use App\Models\Institution;

class StatisticsController extends Controller
{
    public function dashboard()
    {
        $statistics = [
            'users' => User::count(),
            'students' => Student::count(),
            'institutions' => Institution::count(),
            'universities' => Institution::where('type', 'universite')->count(),
            'institutes' => Institution::where('type', 'institut')->count(),
            'faculties' => Faculty::count(),
            'departments' => Department::count(),
            'sections' => Section::count(),
            'filieres' => Filiere::count(),
        ];

        return response()->json($statistics);
    }

    public function detailedStatistics()
    {
        return response()->json([
            'global' => [
                'users' => User::count(),
                'students' => Student::count(),
                'institutions' => Institution::count(),
                'universities' => Institution::where('type', 'universite')->count(),
                'institutes' => Institution::where('type', 'institut')->count(),
                'faculties' => Faculty::count(),
                'departments' => Department::count(),
                'sections' => Section::count(),
                'filieres' => Filiere::count(),
            ],

            'students_by_university' => Institution::withCount('students')
                ->select('id', 'name')
                ->get(),

            'faculties_by_university' => Institution::withCount('faculties')
                ->select('id', 'name')
                ->get(),

            'sections_by_institute' => Institution::withCount('sections')
                ->select('id', 'name')
                ->get(),

            'departments_by_faculty' => Faculty::withCount('departments')
                ->select('id', 'name')
                ->get(),

            'filieres_by_department' => Department::withCount('filieres')
                ->select('id', 'name')
                ->get(),

            'filieres_by_section' => Section::withCount('filieres')
                ->select('id', 'name')
                ->get(),
        ]);
    }
}
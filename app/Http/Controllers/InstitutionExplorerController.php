<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionExplorerController extends Controller
{
   
    public function index()
    {
        $institutions = Institution::with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $institutions
        ]);
    }

   
    public function show($id)
    {
        $institution = Institution::with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $institution
        ]);
    }

    
    public function universities()
    {
        $universities = Institution::where('type', 'universite')
            ->with(['faculties.departments.filieres'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $universities
        ]);
    }

    
    public function institutes()
    {
        $institutes = Institution::where('type', 'institut')
            ->with(['sections.filieres'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $institutes
        ]);
    }

   
    public function smartSearch(Request $request)
    {
        $keyword = $request->keyword;

        $institutions = Institution::with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])
        ->where('name', 'like', "%{$keyword}%")
        ->orWhere('description', 'like', "%{$keyword}%")

        ->orWhereHas('faculties', function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%");
        })

        ->orWhereHas('faculties.departments', function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%");
        })

        ->orWhereHas('faculties.departments.filieres', function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%");
        })

        ->orWhereHas('sections', function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%");
        })

        ->orWhereHas('sections.filieres', function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%");
        })
        ->get();

        return response()->json([
            'success' => true,
            'count' => $institutions->count(),
            'data' => $institutions
        ]);
    }


    public function filterByFaculty($facultyId)
    {
        $institutions = Institution::whereHas('faculties', function ($q) use ($facultyId) {
            $q->where('faculties.id', $facultyId);
        })
        ->with(['faculties.departments.filieres'])
        ->get();

        return response()->json([
            'success' => true,
            'data' => $institutions
        ]);
    }

    
    public function filterBySection($sectionId)
    {
        $institutions = Institution::whereHas('sections', function ($q) use ($sectionId) {
            $q->where('sections.id', $sectionId);
        })
        ->with(['sections.filieres'])
        ->get();

        return response()->json([
            'success' => true,
            'data' => $institutions
        ]);
    }

    
    public function filterByDepartment($departmentId)
    {
        $institutions = Institution::whereHas('faculties.departments', function ($q) use ($departmentId) {
            $q->where('departments.id', $departmentId);
        })
        ->with(['faculties.departments.filieres'])
        ->get();

        return response()->json([
            'success' => true,
            'data' => $institutions
        ]);
    }

    
    public function filterByFiliere($filiereId)
    {
        $institutions = Institution::where(function ($q) use ($filiereId) {

            $q->whereHas('faculties.departments.filieres', function ($q2) use ($filiereId) {
                $q2->where('filieres.id', $filiereId);
            })

            ->orWhereHas('sections.filieres', function ($q2) use ($filiereId) {
                $q2->where('filieres.id', $filiereId);
            });

        })
        ->with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])
        ->get();

        return response()->json([
            'success' => true,
            'data' => $institutions
        ]);
    }

    
    public function advancedSearch(Request $request)
    {
        $query = Institution::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->faculty) {
            $query->whereHas('faculties', function ($q) use ($request) {
                $q->where('faculties.id', $request->faculty);
            });
        }

        if ($request->section) {
            $query->whereHas('sections', function ($q) use ($request) {
                $q->where('sections.id', $request->section);
            });
        }

        if ($request->department) {
            $query->whereHas('faculties.departments', function ($q) use ($request) {
                $q->where('departments.id', $request->department);
            });
        }

        if ($request->filiere) {
            $query->where(function ($q) use ($request) {

                $q->whereHas('faculties.departments.filieres', function ($q2) use ($request) {
                    $q2->where('filieres.id', $request->filiere);
                })

                ->orWhereHas('sections.filieres', function ($q2) use ($request) {
                    $q2->where('filieres.id', $request->filiere);
                });

            });
        }

        $institutions = $query->with([
            'faculties.departments.filieres',
            'sections.filieres'
        ])->get();

        return response()->json([
            'success' => true,
            'count' => $institutions->count(),
            'data' => $institutions
        ]);
    }
}
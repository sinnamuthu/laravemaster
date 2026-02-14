<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Resources\PatientResource;

class PatientController extends Controller
{
    //

        public function index(Request $request)
        {
            $query = Patient::query();

            if ($request->search) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            }

            if ($request->age) {
                $query->where('age', '>=', $request->age);
            }

            $patients = $query->latest()->paginate(5);

            return response()->json([
                'status' => true,
                'message' => 'Patient list',
                'data' => PatientResource::collection($patients),
                'meta' => [
                    'current_page' => $patients->currentPage(),
                    'last_page' => $patients->lastPage(),
                    'total' => $patients->total()
                ]
            ]);
        }


    public function store(Request $request)
        {
            $validated = $request->validate([
                'name'  => 'required|min:3',
                'phone' => 'required|digits:10',
                'age'   => 'nullable|integer'
            ]);

            $patient = Patient::create($validated);

            return response()->json([
                'status' => true,
                'message' => 'Patient created',
                'data' => $patient
            ], 201);
        }
}

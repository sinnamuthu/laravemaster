<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use App\Jobs\SendAppointmentNotification;
use App\Events\AppointmentCreated;
use App\Services\AppointmentService;
use App\Services\DashboardService;
use Illuminate\Support\Facades\Cache;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, DashboardService $service)
    {
        //
        // $patients = Patient::all();

          $query = Patient::query();

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('phone', 'like', '%'.$request->search.'%');
        }
         $patients = $query->latest()->paginate(5)->withQueryString();

         $totalPatients = $service->getTotalPatients();
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, AppointmentService $service)
    {
        //
          $request->validate([
        'name'  => 'required|min:3',
        'phone' => 'required|digits:10',
        'age'   => 'nullable|integer|min:1',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

     $data = $request->all();

     $appointment = $service->create($data);

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('patients', 'public');
    }

    $Patient = Patient::create($data);

    Cache::forget('total_patients'); // clear cache
    Cache::flush();
     SendAppointmentNotification::dispatch($Patient);
     event(new AppointmentCreated($Patient));

    return redirect()->route('patients.create')
                     ->with('success', 'Patient added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\Patient;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
    $patients = Patient::all();
    return view('patients.index', compact('patients'));
    }
}

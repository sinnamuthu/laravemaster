<?php

namespace App\Http\Controllers;
use Carbon\Carbon;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    //

    public function index(){

    $loa = ['test1', 'test2', 'test3'];
     $currentDate = Carbon::now()->format('Y-m-d');
     $currentTime = now()->format('H:i:s');
     return view('service',compact('loa', 'currentDate', 'currentTime'));
    }
}

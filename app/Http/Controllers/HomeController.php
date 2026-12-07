<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request) {
        $query = Schedule::with('train');
        
        if($request->filled('origin') && $request->filled('destination')) {
            $query->where('departure_station', 'like', '%' . $request->origin . '%')
                  ->where('arrival_station', 'like', '%' . $request->destination . '%');
        }
        
        $schedules = $query->get();
        return view('welcome', compact('schedules'));

        $query = Schedule::with('train');

    if ($request->filled('origin')) {
        $query->where('departure_station', 'like', '%' . $request->origin . '%');
    }

    if ($request->filled('destination')) {
        $query->where('arrival_station', 'like', '%' . $request->destination . '%');
    }

    $schedules = $query->get();
    return view('welcome', compact('schedules'));
    }

    
}
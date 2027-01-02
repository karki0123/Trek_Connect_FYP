<?php

namespace App\Http\Controllers;

use App\Models\TrekRoute;

class TrekRouteController extends Controller
{
    public function index()
    {
        $treks = TrekRoute::orderBy('route_name')->get();

        return view('treks.index', ['treks' => $treks]);
    }
}
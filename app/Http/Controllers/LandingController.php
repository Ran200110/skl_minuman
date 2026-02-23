<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $minuman = Minuman::all();
        return view('landing.index', compact('minuman'));
    }
}

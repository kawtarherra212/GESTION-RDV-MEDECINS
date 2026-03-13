<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
class SpecialtyController extends Controller
{
    public function index()
    {
        $specialties = Specialty::all();
        return view('home', compact('specialties'));
    }
}

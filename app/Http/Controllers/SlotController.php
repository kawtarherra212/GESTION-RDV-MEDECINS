<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Slot;

class SlotController extends Controller
{
    public function byDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);

        $slots = Slot::where('doctor_id', $id)
            ->where('is_available', true)
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('slots', compact('doctor', 'slots'));
    }
}

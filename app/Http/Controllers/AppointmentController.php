<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Slot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|exists:slots,id',
            'doctor_id' => 'required|exists:doctors,id',
        ]);

        $slot = Slot::findOrFail($request->slot_id);

        if (!$slot->is_available) {
            return back()->with('error', 'Ce créneau n\'est plus disponible.');
        }

        // Créer le rendez-vous
        Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $slot->doctor_id,
            'slot_id' => $slot->id,
            'status' => 'pending', 
        ]);

        // Marquer le slot comme indisponible
        $slot->update(['is_available' => false]);

        return redirect()->route('dashboard')->with('success', 'Rendez-vous pris avec succès !');
    }

    public function cancel(Appointment $appointment)
    {
        // Vérifier que c'est bien le rdv du patient connecté
        if ($appointment->patient_id !== Auth::id()) {
            abort(403);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => 'patient',
            'cancellation_reason' => 'Annulé par le patient'
        ]);

        // Libérer le slot
        $appointment->slot->update(['is_available' => true]);

        return back()->with('success', 'Rendez-vous annulé.');
    }
}

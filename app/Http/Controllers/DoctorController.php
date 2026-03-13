<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentConfirmed; 
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Slot;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{

    // Afficher la page de création du profil médecin
    public function create()
    {
        // Vérifier si l'utilisateur possède déjà un profil médecin
        if (Auth::user()->doctor) {
            return redirect()->route('doctor.dashboard');
        }

        // Sinon afficher la page pour compléter le profil
        return view('doctor.profile.create');
    }


    // Enregistrer le profil médecin dans la base de données
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'specialty_id' => 'required|exists:specialties,id',
            'phone' => 'required|string',
            'clinic_name' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'bio' => 'nullable|string', 
        ]);

        // Création du profil médecin lié à l'utilisateur connecté
        Doctor::create([
            'user_id' => Auth::id(),
            'specialty_id' => $request->specialty_id,
            'phone' => $request->phone,
            'clinic_name' => $request->clinic_name,
            'address' => $request->address,
            'city' => $request->city,
            'bio' => $request->bio,
            'is_available' => true,
        ]);

        return redirect()->route('doctor.dashboard')
            ->with('success', 'Votre profil a été créé avec succès. Bienvenue !');
    }


    // Mettre à jour les informations du profil médecin
    public function updateProfile(Request $request)
    {
        // Validation des nouvelles données
        $request->validate([
            'specialty_id' => 'required|exists:specialties,id',
            'phone' => 'required|string',
            'clinic_name' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'bio' => 'nullable|string',
        ]);

        // Récupérer le profil du médecin lié à l'utilisateur connecté
        $doctor = Auth::user()->doctor;

        // Mise à jour des informations
        $doctor->update([
            'specialty_id' => $request->specialty_id,
            'phone' => $request->phone,
            'clinic_name' => $request->clinic_name,
            'address' => $request->address,
            'city' => $request->city,
            'bio' => $request->bio,
        ]);

        return back()->with('status', 'doctor-profile-updated');
    }


    // Afficher les médecins selon une spécialité donnée
    public function bySpecialty($id)
    {
        // Trouver la spécialité ou retourner erreur 404 si elle n'existe pas
        $specialty = Specialty::findOrFail($id);

        // Récupérer tous les médecins ayant cette spécialité
        $doctors = Doctor::where('specialty_id', $id)
            ->with('user') // charger les informations utilisateur
            ->get();

        return view('doctors', compact('doctors', 'specialty'));
    }


    // Afficher les créneaux disponibles d'un médecin
    public function slots($id)
    {
        // Récupérer le médecin avec son utilisateur et sa spécialité
        $doctor = Doctor::with('user', 'specialty')->findOrFail($id);

        // Récupérer uniquement les créneaux disponibles
        $slots = $doctor->slots()
            ->where('is_available', true)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('slots', compact('doctor', 'slots'));
    }


    // Dashboard du médecin
    public function dashboard()
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est bien un médecin
        if ($user->role !== 'doctor') {
            abort(403);
        }

        // Récupérer le profil médecin lié à cet utilisateur
        $doctor = $user->doctor;

        // Si le profil n'existe pas, rediriger vers la création du profil
        if (!$doctor) {
            return redirect()->route('doctor.profile.create')
                ->with('warning', 'Veuillez compléter votre profil médecin.');
        }

        // Récupérer les créneaux du médecin
        $slots = $doctor->slots()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        // Récupérer les rendez-vous du médecin
        $appointments = $doctor->appointments()
            ->with(['patient', 'slot'])
            ->orderBy('id', 'desc')
            ->get();

        return view('doctor.dashboard', compact('doctor', 'slots', 'appointments'));
    }


    // Ajouter un nouveau créneau disponible
    public function storeSlot(Request $request)
    {
        // Validation des données
        $request->validate([
            'date' => 'required|date|after_or_equal:today', 
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $doctor = Auth::user()->doctor;

        // Création du créneau
        $doctor->slots()->create([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => true,
        ]);

        return back()->with('success', 'Créneau ajouté avec succès.');
    }


    // Supprimer un créneau
    public function destroySlot(Slot $slot)
    {
        // Vérifier que ce créneau appartient au médecin connecté
        if ($slot->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        // Si la date du créneau est passée, on peut le supprimer
        if (\Carbon\Carbon::parse($slot->date)->isPast()) {
            $slot->delete();
            return back()->with('success', 'Créneau ancien supprimé avec succès.');
        }

        // Si le créneau est réservé, on ne peut pas le supprimer
        if (!$slot->is_available) {
            return back()->with('error', 
                'Impossible de supprimer un créneau réservé tant que la date n\'est pas passée.');
        }

        return back()->with('success', 'Créneau supprimé.');
    }


    // Mise à jour du statut d'un rendez-vous
    public function updateAppointment(Request $request, Appointment $appointment)
    {
        // Vérifier que le rendez-vous appartient à ce médecin
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        // Validation du statut
        $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        $oldStatus = $appointment->status;

        // Mise à jour du statut
        $appointment->update([
            'status' => $request->status
        ]);

        // Si le rendez-vous est annulé
        if ($request->status === 'cancelled') {

            $appointment->update([
                'cancelled_by' => 'doctor',
                'cancellation_reason' => 'Annulé par le médecin'
            ]);

            // rendre le créneau disponible à nouveau
            $appointment->slot->update([
                'is_available' => true
            ]);
        }

        // Si le rendez-vous est confirmé pour la première fois
        elseif ($request->status === 'confirmed' && $oldStatus === 'pending') {

            // envoyer un email de confirmation au patient
            Mail::to($appointment->patient->email)
                ->send(new AppointmentConfirmed($appointment));
        }

        return back()->with('success', 'Rendez-vous mis à jour.');
    }
}
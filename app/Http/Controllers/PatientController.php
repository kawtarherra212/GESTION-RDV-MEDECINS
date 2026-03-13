<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // permet de récupérer l'utilisateur connecté
use App\Models\Appointment;
use App\Models\User; 

class PatientController extends Controller
{
    // Afficher le dashboard du patient
    public function dashboard()
    {
        // Récupérer l'utilisateur actuellement connecté
        $user = Auth::user();
        
        // Vérifier si l'utilisateur est bien un patient
        if ($user->role !== 'patient') {
            abort(403, 'Accès non autorisé'); // bloquer l'accès si ce n'est pas un patient
        }

        // Récupérer les rendez-vous du patient
        $appointments = $user->appointments()

            // joindre la table slots pour utiliser la date et l'heure
            ->join('slots', 'appointments.slot_id', '=', 'slots.id')

            // sélectionner uniquement les colonnes de la table appointments
            ->select('appointments.*')

            // charger les relations pour éviter plusieurs requêtes à la base de données
            ->with([
                'doctor.user',     // informations de l'utilisateur médecin
                'doctor.specialty',// spécialité du médecin
                'slot'             // informations du créneau (date, heure)
            ])

            // trier les rendez-vous par date (les plus récents en premier)
            ->orderBy('slots.date', 'desc')

            // puis trier par heure
            ->orderBy('slots.start_time', 'desc')

            // exécuter la requête et récupérer les résultats
            ->get();

        // envoyer les données à la vue dashboard du patient
        return view('patient.dashboard', compact('user', 'appointments'));
    }


    // Mettre à jour le profil du patient
    public function updateProfile(Request $request)
    {
        // récupérer l'utilisateur connecté
        $user = Auth::user();

        // vérifier que l'utilisateur est bien un patient
        if ($user->role !== 'patient') {
            abort(403, 'Accès non autorisé');
        }

        // validation des données envoyées par le formulaire
        $request->validate([
            'name' => 'required|string|max:255', // nom obligatoire
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            // email doit être unique sauf pour cet utilisateur
        ]);

        // mise à jour des informations du profil
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // redirection vers le dashboard avec message de succès
        return redirect()
            ->route('patient.dashboard')
            ->with('success', 'Profil mis à jour avec succès !');
    }
}
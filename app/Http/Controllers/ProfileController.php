<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest; // Request personnalisé pour valider les données du profil
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // gestion de l'authentification
use Illuminate\Support\Facades\Redirect; // redirection
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Afficher la page du profil de l'utilisateur
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(), // récupérer l'utilisateur connecté
        ]);
    }

    /**
     * Mettre à jour les informations du profil
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // remplir les données de l'utilisateur avec les données validées
        $request->user()->fill($request->validated());

        // vérifier si l'email a été modifié
        if ($request->user()->isDirty('email')) {

            // si l'email change, on supprime la vérification précédente
            $request->user()->email_verified_at = null;
        }

        // sauvegarder les modifications dans la base de données
        $request->user()->save();

        // rediriger vers la page profile avec message de succès
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function destroy(Request $request): RedirectResponse
    {
        // validation du mot de passe pour confirmer la suppression du compte
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        // récupérer l'utilisateur connecté
        $user = $request->user();

        // déconnecter l'utilisateur
        Auth::logout();

        // supprimer l'utilisateur de la base de données
        $user->delete();

        // invalider la session actuelle
        $request->session()->invalidate();

        // régénérer le token CSRF pour sécurité
        $request->session()->regenerateToken();

        // rediriger vers la page d'accueil
        return Redirect::to('/');
    }
}
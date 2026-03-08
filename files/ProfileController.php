<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Affiche le profil de l'utilisateur connecté.
     */
    public function show()
    {
        $user = Auth::user()->load('agence');

        // Statistiques selon le rôle
        $stats = [];

        if ($user->isAdmin()) {
            $stats = [
                'tickets_total'   => \App\Models\Ticket::count(),
                'tickets_ouverts' => \App\Models\Ticket::whereIn('statut', ['nouveau', 'en_cours'])->count(),
                'tickets_resolus' => \App\Models\Ticket::where('statut', 'resolu')->count(),
                'derniere_connexion' => now()->format('d/m/Y H:i'),
            ];
        } elseif ($user->isTechnicien()) {
            $stats = [
                'tickets_assignes'  => \App\Models\Ticket::where('technicien_id', $user->id)->count(),
                'tickets_en_cours'  => \App\Models\Ticket::where('technicien_id', $user->id)->where('statut', 'en_cours')->count(),
                'tickets_resolus'   => \App\Models\Ticket::where('technicien_id', $user->id)->where('statut', 'resolu')->count(),
                'interventions'     => \App\Models\Intervention::where('technicien_id', $user->id)->count(),
            ];
        } else {
            // Client
            $stats = [
                'tickets_total'   => \App\Models\Ticket::where('client_id', $user->id)->count(),
                'tickets_ouverts' => \App\Models\Ticket::where('client_id', $user->id)->whereIn('statut', ['nouveau', 'en_cours'])->count(),
                'tickets_resolus' => \App\Models\Ticket::where('client_id', $user->id)->where('statut', 'resolu')->count(),
                'membre_depuis'   => $user->created_at->format('d/m/Y'),
            ];
        }

        return view('profile.show', compact('user', 'stats'));
    }

    /**
     * Met à jour les informations du profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'      => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
        ];

        // Champs supplémentaires pour les clients
        if ($user->isClient()) {
            $rules['numero_moov']  = ['nullable', 'string', 'max:20'];
            $rules['type_contrat'] = ['required', 'in:prepaye,postpaye,entreprise'];
            $rules['agence_id']    = ['required', 'exists:agences,id'];
        }

        $validated = $request->validate($rules);

        $user->update($validated);

        return back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Met à jour le mot de passe de l'utilisateur.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'current_password'],
            'password'              => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'password_confirmation' => ['required'],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.min'                      => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.letters'                  => 'Le nouveau mot de passe doit contenir au moins une lettre.',
            'password.numbers'                  => 'Le nouveau mot de passe doit contenir au moins un chiffre.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success_password', 'Mot de passe modifié avec succès.');
    }
}

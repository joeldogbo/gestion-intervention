<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Agence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Contrôleur de gestion des utilisateurs.
 * Accès réservé aux administrateurs.
 */
class UserController extends Controller
{
    /**
     * Liste tous les utilisateurs.
     */
    public function index(Request $request)
    {
        $query = User::with('agence');

        // Filtres
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('agence_id')) {
            $query->where('agence_id', $request->agence_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users   = $query->orderBy('name')->paginate(15)->withQueryString();
        $agences = Agence::orderBy('nom')->get();

        return view('users.index', compact('users', 'agences'));
    }

    /**
     * Formulaire de création d'un utilisateur.
     */
    public function create()
    {
        $agences = Agence::orderBy('nom')->get();
        return view('users.create', compact('agences'));
    }

    /**
     * Enregistre un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,technicien,client',
            'agence_id' => 'required|exists:agences,id',
            'telephone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
                         ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Détail d'un utilisateur.
     */
    public function show(User $user)
    {
        $user->load(['agence', 'ticketsDemandes', 'ticketsAssignes', 'interventions']);
        return view('users.show', compact('user'));
    }

    /**
     * Formulaire de modification d'un utilisateur.
     */
    public function edit(User $user)
    {
        $agences = Agence::orderBy('nom')->get();
        return view('users.edit', compact('user', 'agences'));
    }

    /**
     * Met à jour un utilisateur.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|in:admin,technicien,client',
            'agence_id' => 'required|exists:agences,id',
            'telephone' => 'nullable|string|max:20',
            'password'  => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
                         ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprime (soft delete) un utilisateur.
     */
    public function destroy(User $user)
    {
        // Impossible de supprimer son propre compte
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'Utilisateur supprimé avec succès.');
    }
}

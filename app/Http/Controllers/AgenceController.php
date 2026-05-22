<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;

/**
 * Contrôleur CRUD des agences.
 * Accès réservé aux administrateurs.
 */
class AgenceController extends Controller
{
    /**
     * Liste toutes les agences.
     */
    public function index()
    {
        $agences = Agence::withCount('users', 'tickets')
                         ->orderBy('nom')
                         ->paginate(15);

        return view('agences.index', compact('agences'));
    }

    /**
     * Formulaire de création d'une agence.
     */
    public function create()
    {
        return view('agences.create');
    }

    /**
     * Enregistre une nouvelle agence.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:100|unique:agences,nom',
            'adresse'           => 'required|string|max:255',
            'ville'             => 'required|string|max:100',
        ]);

        Agence::create($validated);

        return redirect()->route('agences.index')
                         ->with('success', 'Secteur créé avec succès.');
    }

    /**
     * Détail d'une agence.
     */
    public function show(Agence $agence)
    {
        $agence->load(['users', 'tickets.client', 'tickets.technicien']);
        return view('agences.show', compact('agence'));
    }

    /**
     * Formulaire de modification d'une agence.
     */
    public function edit(Agence $agence)
    {
        return view('agences.edit', compact('agence'));
    }

    /**
     * Met à jour une agence.
     */
    public function update(Request $request, Agence $agence)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:100|unique:agences,nom,' . $agence->id,
            'adresse'           => 'required|string|max:255',
            'ville'             => 'required|string|max:100',
        ]);

        $agence->update($validated);

        return redirect()->route('agences.index')
                         ->with('success', 'Secteur mis à jour avec succès.');
    }

    /**
     * Supprime (soft delete) une agence.
     */
    public function destroy(Agence $agence)
    {
        // Empêcher la suppression si des utilisateurs sont rattachés
        if ($agence->users()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer cette agence : des utilisateurs y sont rattachés.');
        }

        $agence->delete();

        return redirect()->route('agences.index')
                         ->with('success', 'Agence supprimée avec succès.');
    }
}

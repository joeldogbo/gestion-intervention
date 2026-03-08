<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Agence;
use App\Models\Intervention;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total'    => Ticket::count(),
                'nouveau'  => Ticket::where('statut', 'nouveau')->count(),
                'en_cours' => Ticket::where('statut', 'en_cours')->count(),
                'resolu'   => Ticket::where('statut', 'resolu')->count(),
                'clos'     => Ticket::where('statut', 'clos')->count(),
            ];
            $ticketsRecents        = Ticket::with(['client', 'technicien', 'agence'])->latest()->take(10)->get();
            $interventionsRecentes = Intervention::with(['ticket', 'technicien'])->latest()->take(5)->get();
            $statsAgences          = Agence::withCount([
                'tickets',
                'tickets as tickets_ouverts_count' => fn($q) => $q->whereIn('statut', ['nouveau', 'en_cours']),
            ])->get();
            $totalClients     = User::where('role', 'client')->count();
            $totalTechniciens = User::where('role', 'technicien')->count();
            $totalAgences     = Agence::count();
            $totalUsers       = User::count(); // ✅ tous les utilisateurs confondus

        } elseif ($user->isTechnicien()) {
            $stats = [
                'total'    => Ticket::where('technicien_id', $user->id)->count(),
                'nouveau'  => Ticket::where('technicien_id', $user->id)->where('statut', 'nouveau')->count(),
                'en_cours' => Ticket::where('technicien_id', $user->id)->where('statut', 'en_cours')->count(),
                'resolu'   => Ticket::where('technicien_id', $user->id)->where('statut', 'resolu')->count(),
                'clos'     => Ticket::where('technicien_id', $user->id)->where('statut', 'clos')->count(),
            ];
            $ticketsRecents        = Ticket::with(['client', 'agence'])->where('technicien_id', $user->id)->latest()->take(10)->get();
            $interventionsRecentes = Intervention::with(['ticket'])->where('technicien_id', $user->id)->latest()->take(5)->get();
            $statsAgences          = collect();
            $totalClients          = 0;
            $totalTechniciens      = 0;
            $totalAgences          = 0;
            $totalUsers            = 0;

        } else {
            // Client — vue épurée
            $stats = [
                'total'    => Ticket::where('client_id', $user->id)->count(),
                'nouveau'  => Ticket::where('client_id', $user->id)->where('statut', 'nouveau')->count(),
                'en_cours' => Ticket::where('client_id', $user->id)->where('statut', 'en_cours')->count(),
                'resolu'   => Ticket::where('client_id', $user->id)->where('statut', 'resolu')->count(),
                'clos'     => Ticket::where('client_id', $user->id)->where('statut', 'clos')->count(),
            ];
            $ticketsRecents        = Ticket::with(['agence'])->where('client_id', $user->id)->latest()->take(10)->get();
            $interventionsRecentes = collect();
            $statsAgences          = collect();
            $totalClients          = 0;
            $totalTechniciens      = 0;
            $totalAgences          = 0;
            $totalUsers            = 0;
        }

        return view('dashboard.index', compact(
            'stats',
            'ticketsRecents',
            'interventionsRecentes',
            'statsAgences',
            'totalClients',
            'totalTechniciens',
            'totalAgences',
            'totalUsers' // ✅ ajouté ici
        ));
    }
}
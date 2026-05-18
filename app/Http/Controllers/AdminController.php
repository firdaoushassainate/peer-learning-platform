<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Seance;
use App\Models\Matiere;
use App\Models\DemandeSeance;

class AdminController extends Controller
{
    public function index(){
        $stats = [
            'etudiants'       => User::where('role', 'etudiant')->count(),
            'seances_actives' => Seance::where('statut', 'active')->count(),
            'demandes'        => DemandeSeance::where('statut_demande', 'en_attente')->count(),
            'matieres'        => Matiere::count(),
        ];

        $recentSeances = Seance::with(['user', 'matiere'])
            ->latest()
            ->take(4)
            ->get();

        $recentDemandes = DemandeSeance::with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSeances', 'recentDemandes'));
    }
    
}

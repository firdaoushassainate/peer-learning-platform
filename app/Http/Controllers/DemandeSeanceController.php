<?php

namespace App\Http\Controllers;

use App\Models\DemandeSeance;
use Illuminate\Http\Request;

class DemandeSeanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $demandes = DemandeSeance::with(['user', 'seance'])->paginate(10);
            return view('admin.demandes.index', compact('demandes'));
        }

        $demandes = DemandeSeance::with(['user', 'seance'])
            ->where('user_id', auth()->id())
            ->paginate(10);

        return view('demandes.index', compact('demandes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('demandes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sujet'       => 'required|string|max:255',
            'description' => 'required|string|max:5000',
        ]);

        DemandeSeance::create([
            'sujet'          => $request->sujet,
            'description'    => $request->description,
            'date_demande'   => now(),
            'statut_demande' => DemandeSeance::STATUT_EN_ATTENTE,
            'user_id'        => auth()->id(),
        ]);

        return back()->with('success', 'Demande envoyée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DemandeSeance $demande)
    {
         $request->validate([
            'statut_demande' => 'required|string|in:en_attente,acceptee,refusee',
        ]);

        $demande->update(['statut_demande' => $request->statut_demande]);

        return back()->with('success', 'Statut de la demande mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DemandeSeance $demande)
    {
        abort_unless($demande->user_id === auth()->id() && $demande->statut_demande === DemandeSeance::STATUT_EN_ATTENTE, 403);
        $demande->delete();
        return back()->with('success', 'Demande annulée.');
    }
}

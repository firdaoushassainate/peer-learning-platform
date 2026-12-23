<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seance;
use App\Models\Matiere;

class SeanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'matiere_id' => 'nullable|integer|exists:matieres,id',
            'statut' => 'nullable|string|in:active,expiree,annulee',
            'date' => 'nullable|date_format:Y-m-d',
        ]);

         $seances = Seance::with(['user', 'matiere'])
            ->when($request->matiere_id, fn($q) => $q->where('matiere_id', $request->matiere_id))
            ->when($request->statut,     fn($q) => $q->where('statut', $request->statut))
            ->when($request->date,       fn($q) => $q->whereDate('date_seance', $request->date))
            ->paginate(10)->withQueryString();

        $matieres = Matiere::all();

        if (auth()->user()->isAdmin()) {
            return view('admin.seances.index', compact('seances', 'matieres'));
        }

        return view('seances.index', compact('seances', 'matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        return view('seances.create', compact('matieres')); 
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string|max:5000',
            'matiere_id'   => 'required|integer|exists:matieres,id',
            'date_seance'  => 'required|date_format:Y-m-d|after:today',
            'heure_seance' => 'required|date_format:H:i',
            'duree'        => 'required|integer|min:30|max:1440',
            'lieu'         => 'required|string|max:255',
        ]);

        // Verifier contrainte unique (un etudiant, une seance par matiere)
        $existe = Seance::where('user_id', auth()->id())
            ->where('matiere_id', $request->matiere_id)
            ->exists();

        if ($existe) {
            return back()->withErrors([
                'matiere_id' => 'Vous avez déjà proposé une séance pour cette matière.'
            ]);
        }

        Seance::create([
            ...$validated,
            'user_id' => auth()->id(),
            'statut'  => 'active',
        ]);

        return redirect()->route('seances.index')
            ->with('success', 'Séance proposée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Seance $seance)
    {
        $seance->load(['user', 'matiere']);
        return view('seances.show', compact('seance'));
    }

    public function edit(Seance $seance)
    {
        //
    }

    public function update(Request $request, Seance $seance)
    {
        // Seul l'admin ou le propriétaire peut modifier
        if (!auth()->user()->isAdmin() && auth()->id() !== $seance->user_id) {
            abort(403);
        }

        $request->validate([
            'statut' => 'required|string|in:active,expiree,annulee',
        ]);

        $seance->update(['statut' => $request->statut]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Seance $seance)
    {
        // Seul l'admin ou le propriétaire peut supprimer
        if (!auth()->user()->isAdmin() && auth()->id() !== $seance->user_id) {
            abort(403);
        }

        $seance->delete();

        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.seances.index')->with('success', 'Séance supprimée.');
        }

        return redirect()->route('seances.index')->with('success', 'Séance supprimée.');
    }
}

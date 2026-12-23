<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'annee' => 'nullable|string|max:255',
            'filiere' => 'nullable|string|in:tronc_commun,2IA,2SCL,BI&A,CSCMC,D2S,GD,GL,IDF,SSE',
        ]);

        $matieres = Matiere::when($request->filiere, function ($query) use ($request) {
                return $query->where('filiere', $request->filiere);
            })
            ->when($request->annee, function ($query) use ($request) {
                return $query->where('annee', $request->annee);
            })
            ->paginate(10)->withQueryString();

        if (auth()->user()->isAdmin()) {
            return view('admin.matieres.index', compact('matieres'));
        }

        return view('matieres.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.matieres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_matiere' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'filiere'     => 'required|string|in:tronc_commun,2IA,2SCL,BI&A,CSCMC,D2S,GD,GL,IDF,SSE',
            'annee'       => 'required|string|max:255',
        ]);

        Matiere::create($validated);

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere)
    {
        $seances = $matiere->seances()->where('statut', 'active')->get();
        $videos  = $matiere->liensVideos;

        return view('matieres.show', compact('matiere', 'seances', 'videos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matiere $matiere)
    {
         return view('admin.matieres.edit', compact('matiere'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matiere $matiere)
    {
        $validated = $request->validate([
            'nom_matiere' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'filiere'     => 'required|string|in:tronc_commun,2IA,2SCL,BI&A,CSCMC,D2S,GD,GL,IDF,SSE',
            'annee'       => 'required|string|max:255',
        ]);

        $matiere->update($validated);

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matiere $matiere)
    {
         $matiere->delete();

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière supprimée.');
    }
 }


<?php

namespace App\Http\Controllers;

use App\Models\LienVideo;
use App\Models\Matiere;
use Illuminate\Http\Request;

class LienVideoController extends Controller
{
    public function index()
    {
        $videos   = LienVideo::with('matiere')->paginate(10);
        $matieres = Matiere::all();
        return view('admin.lien-videos.index', compact('videos', 'matieres'));
    }

    public function create()
    {
        $matieres = Matiere::all();
        return view('admin.lien-videos.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'      => 'required|string|max:255',
            'lien'       => 'required|url:http,https|max:255',
            'matiere_id' => 'required|integer|exists:matieres,id',
        ]);

        LienVideo::create($validated);

        return back()->with('success', 'Lien vidéo ajouté avec succès.');
    }

    public function destroy(LienVideo $liensVideo)
    {
        $liensVideo->delete();
        return back()->with('success', 'Lien vidéo supprimé.');
    }
}

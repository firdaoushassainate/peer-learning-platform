@extends('layouts.admin')
@section('title', 'Modifier une matière')
@section('content')

    <div class="max-w-2xl bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('admin.matieres.update', $matiere) }}">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nom de la matière</label>
                <input type="text" name="nom_matiere" value="{{ old('nom_matiere', $matiere->nom_matiere) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border rounded px-3 py-2" required>{{ old('description', $matiere->description) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Filière</label>
                <select name="filiere" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choisir une filière --</option>
                    @foreach(['tronc_commun','2IA','2SCL','BI&A','CSCMC','D2S','GD','GL','IDF','SSE'] as $f)
                        <option value="{{ $f }}" {{ $matiere->filiere == $f ? 'selected' : '' }}>{{ $f }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Année</label>
                <input type="text" name="annee" value="{{ old('annee', $matiere->annee) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Enregistrer
            </button>
        </form>
    </div>

@endsection
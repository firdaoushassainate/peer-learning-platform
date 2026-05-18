@extends('layouts.admin')
@section('title', 'Ajouter une matière')
@section('content')

    <div class="max-w-2xl bg-white rounded-xl shadow p-6">
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.matieres.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nom de la matière</label>
                <input type="text" name="nom_matiere" value="{{ old('nom_matiere') }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border rounded px-3 py-2" required>{{ old('description') }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Filière</label>
                <select name="filiere" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Choisir une filière --</option>
                    <option value="tronc_commun">Tronc Commun</option>
                    <option value="2IA">2IA</option>
                    <option value="2SCL">2SCL</option>
                    <option value="BI&A">BI&amp;A</option>
                    <option value="CSCMC">CSCMC</option>
                    <option value="D2S">D2S</option>
                    <option value="GD">GD</option>
                    <option value="GL">GL</option>
                    <option value="IDF">IDF</option>
                    <option value="SSE">SSE</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Année</label>
                <input type="text" name="annee" value="{{ old('annee') }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Ajouter
            </button>
        </form>
    </div>

@endsection
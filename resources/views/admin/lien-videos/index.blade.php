@extends('layouts.admin')
@section('title', 'Liens Vidéos')
@section('content')

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Formulaire ajout -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="font-bold mb-4">Ajouter un lien vidéo</h3>
        <form method="POST" action="{{ route('admin.liens-videos.store') }}">
            @csrf
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Titre</label>
                    <input type="text" name="titre" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">URL</label>
                    <input type="url" name="lien" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Matière</label>
                    <select name="matiere_id" class="w-full border rounded px-3 py-2" required>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}">{{ $matiere->nom_matiere }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Ajouter
            </button>
        </form>
    </div>

    <!-- Liste -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Titre</th>
                    <th class="px-6 py-3 text-left">Matière</th>
                    <th class="px-6 py-3 text-left">Lien</th>
                    <th class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($videos as $video)
                    <tr>
                        <td class="px-6 py-4">{{ $video->titre }}</td>
                        <td class="px-6 py-4">{{ $video->matiere->nom_matiere }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ $video->lien }}" target="_blank" class="text-blue-600 hover:underline">
                                Voir →
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.liens-videos.destroy', $video) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs"
                                        onclick="return confirm('Supprimer ce lien ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucun lien vidéo.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $videos->links() }}</div>
    </div>

@endsection
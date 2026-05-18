@extends('layouts.admin')
@section('title', 'Gestion des matières')
@section('content')

    <div class="flex justify-between mb-6">
        <h2 class="text-xl font-bold">Matières</h2>
        <a href="{{ route('admin.matieres.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Ajouter une matière
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Nom</th>
                    <th class="px-6 py-3 text-left">Filière</th>
                    <th class="px-6 py-3 text-left">Année</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($matieres as $matiere)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $matiere->nom_matiere }}</td>
                        <td class="px-6 py-4">{{ $matiere->filiere }}</td>
                        <td class="px-6 py-4">{{ $matiere->annee }}</td>
                        <td class="px-6 py-4 flex gap-3">
                            <a href="{{ route('admin.matieres.edit', $matiere) }}"
                               class="text-blue-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.matieres.destroy', $matiere) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline"
                                        onclick="return confirm('Supprimer cette matière ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune matière.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $matieres->links() }}</div>
    </div>

@endsection
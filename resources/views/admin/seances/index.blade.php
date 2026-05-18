@extends('layouts.admin')
@section('title', 'Modération des séances')
@section('content')

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Titre</th>
                    <th class="px-6 py-3 text-left">Matière</th>
                    <th class="px-6 py-3 text-left">Étudiant</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($seances as $seance)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $seance->titre }}</td>
                        <td class="px-6 py-4">{{ $seance->matiere->nom_matiere }}</td>
                        <td class="px-6 py-4">{{ $seance->user->name }}</td>
                        <td class="px-6 py-4">{{ $seance->date_seance }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $seance->statut == 'active' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $seance->statut == 'annulee' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $seance->statut == 'expiree' ? 'bg-gray-100 text-gray-700' : '' }}">
                                {{ $seance->statut }}
                            </span>
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <form method="POST" action="{{ route('admin.seances.update', $seance) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="statut" value="active">
                                <button type="submit" class="text-green-600 hover:underline text-xs">Valider</button>
                            </form>
                            <form method="POST" action="{{ route('admin.seances.update', $seance) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="statut" value="annulee">
                                <button type="submit" class="text-red-600 hover:underline text-xs">Refuser</button>
                            </form>
                            <form method="POST" action="{{ route('admin.seances.destroy', $seance) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-600 hover:underline text-xs"
                                        onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Aucune séance.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $seances->links() }}</div>
    </div>

@endsection
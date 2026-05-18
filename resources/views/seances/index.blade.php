<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Séances de révision</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <!-- Filtres -->
        <form method="GET" class="mb-6 flex gap-4 flex-wrap">
            <select name="matiere_id" class="border rounded px-3 py-2">
                <option value="">Toutes les matières</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                        {{ $matiere->nom_matiere }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="border rounded px-3 py-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Filtrer
            </button>
        </form>

        <!-- Cards séances -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($seances as $seance)
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-lg">{{ $seance->titre }}</h3>
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                            {{ $seance->statut }}
                        </span>
                    </div>
                    <p class="text-sm text-blue-600">{{ $seance->matiere->nom_matiere }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Par {{ $seance->user->name }} {{ $seance->user->prenom }}
                    </p>
                    <div class="mt-3 text-sm text-gray-600 space-y-1">
                        <p>📅 {{ $seance->date_seance }}</p>
                        <p>🕐 {{ $seance->heure_seance }} ({{ $seance->duree }} min)</p>
                        <p>📍 {{ $seance->lieu }}</p>
                    </div>
                    <a href="{{ route('seances.show', $seance) }}"
                       class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                        Voir détail
                    </a>
                </div>
            @empty
                <p class="text-gray-500">Aucune séance disponible.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $seances->links() }}</div>
    </div>
</x-app-layout>
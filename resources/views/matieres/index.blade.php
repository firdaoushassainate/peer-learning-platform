<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Matières</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <!-- Filtre -->
        <form method="GET" class="mb-6 flex gap-4">
            <select name="filiere" class="border rounded px-3 py-2">
                <option value="">Toutes les filières</option>
                <option value="tronc_commun" {{ request('filiere') == 'tronc_commun' ? 'selected' : '' }}>
                    Tronc Commun
                </option>
                <option value="filiere_nom" {{ request('filiere') == 'filiere_nom' ? 'selected' : '' }}>
                    Filière
                </option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Filtrer
            </button>
        </form>

        <!-- Liste des matières -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($matieres as $matiere)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg">{{ $matiere->nom_matiere }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $matiere->filiere }}</p>
                    <p class="text-gray-500 text-sm">Année : {{ $matiere->annee }}</p>
                    <p class="text-gray-600 mt-2 text-sm">{{ $matiere->description }}</p>
                    <a href="{{ route('matieres.show', $matiere) }}"
                       class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                        Voir les séances →
                    </a>
                </div>
            @empty
                <p class="text-gray-500">Aucune matière disponible.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $matieres->links() }}
        </div>

    </div>
</x-app-layout>
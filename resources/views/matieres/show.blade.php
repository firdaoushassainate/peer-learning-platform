<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $matiere->nom_matiere }}</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <!-- Infos matière -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <p class="text-gray-600">{{ $matiere->description }}</p>
            <p class="text-sm text-gray-400 mt-2">Filière : {{ $matiere->filiere }} | Année : {{ $matiere->annee }}</p>

            <a href="{{ route('demandes.create') }}?matiere={{ $matiere->id }}"
               class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Demander une séance
            </a>
        </div>

        <!-- Séances actives -->
        <h3 class="text-lg font-bold mb-4">Séances proposées</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            @forelse($seances as $seance)
                <div class="bg-white rounded-lg shadow p-4">
                    <h4 class="font-semibold">{{ $seance->titre }}</h4>
                    <p class="text-sm text-gray-500">Par {{ $seance->user->name }} {{ $seance->user->prenom }}</p>
                    <p class="text-sm mt-2">📅 {{ $seance->date_seance }} à {{ $seance->heure_seance }}</p>
                    <p class="text-sm">📍 {{ $seance->lieu }}</p>
                    <a href="{{ route('seances.show', $seance) }}"
                       class="mt-2 inline-block text-blue-600 text-sm hover:underline">
                        Voir détail →
                    </a>
                </div>
            @empty
                <p class="text-gray-500">Aucune séance active pour cette matière.</p>
            @endforelse
        </div>

        <!-- Liens vidéos -->
        <h3 class="text-lg font-bold mb-4">Anciennes séances enregistrées</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($videos as $video)
                <div class="bg-white rounded-lg shadow p-4">
                    <h4 class="font-semibold">{{ $video->titre }}</h4>
                    <a href="{{ $video->lien }}" target="_blank"
                       class="text-blue-600 text-sm hover:underline">
                        🎥 Voir la vidéo →
                    </a>
                </div>
            @empty
                <p class="text-gray-500">Aucune vidéo disponible.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>
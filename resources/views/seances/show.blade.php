<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Détail de la séance</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow p-6">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif

            <!-- En-tête -->
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $seance->titre }}</h3>
                <span class="text-sm px-3 py-1 rounded-full
                    {{ $seance->statut == 'active'  ? 'bg-green-100 text-green-700' : '' }}
                    {{ $seance->statut == 'annulee' ? 'bg-red-100 text-red-700'   : '' }}
                    {{ $seance->statut == 'expiree' ? 'bg-gray-100 text-gray-600' : '' }}">
                    {{ ucfirst($seance->statut) }}
                </span>
            </div>

            <!-- Infos -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600 mb-4">
                <div>
                    <p class="font-semibold text-gray-700 mb-1">Matière</p>
                    <p class="text-blue-600">{{ $seance->matiere->nom_matiere }}</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-1">Proposée par</p>
                    <p>{{ $seance->user->name }} {{ $seance->user->prenom }}</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-1">Date</p>
                    <p>📅 {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-1">Heure</p>
                    <p>🕐 {{ $seance->heure_seance }} ({{ $seance->duree }} min)</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-1">Lieu</p>
                    <p>📍 {{ $seance->lieu }}</p>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <p class="font-semibold text-gray-700 mb-1">Description</p>
                <p class="text-gray-600 bg-gray-50 rounded p-3">{{ $seance->description }}</p>
            </div>

            <!-- Actions -->
            <div class="flex gap-3">
                <a href="{{ route('seances.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                    ← Retour
                </a>

                @if(auth()->id() === $seance->user_id)
                    <form method="POST" action="{{ route('seances.destroy', $seance) }}">
                        @csrf @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer cette séance ?')"
                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

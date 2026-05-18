<x-app-layout>
    <div class="min-h-screen bg-gray-50">

        <!-- Hero Banner -->
        <div class="text-white py-10 px-6" style="background: linear-gradient(to right, #6b0f1a, #a01020);">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center gap-4 mb-4">
                    <div>
                        <h1 class="text-3xl font-bold">Bienvenue, {{ Auth::user()->prenom }} 👋</h1>
                        <p class="text-red-200 text-sm">Plateforme de révision collaborative — ENSIAS</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 mt-6">
                    <a href="{{ route('seances.create') }}"
                       class="bg-white text-red-800 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition">
                        📢 Proposer une séance
                    </a>
                    <a href="{{ route('demandes.create') }}"
                       class="bg-white text-red-800 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition">
                        📩 Demander une séance
                    </a>
                    <a href="{{ route('demandes.index') }}"
                       class="bg-white text-red-800 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition">
                        📋 Mes demandes
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-10">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
                    <p class="text-gray-500 text-sm">Séances disponibles</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $seances->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
                    <p class="text-gray-500 text-sm">Matières</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $matieres->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
                    <p class="text-gray-500 text-sm">Mes demandes</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">
                        {{ \App\Models\DemandeSeance::where('user_id', auth()->id())->count() }}
                    </p>
                </div>
            </div>

            <!-- Prochaines séances -->
            <div class="mb-10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">📅 Prochaines séances</h2>
                    <a href="{{ route('seances.index') }}" class="text-blue-600 text-sm hover:underline">Voir toutes →</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($seances as $seance)
                        <div class="bg-white rounded-xl shadow hover:shadow-md transition p-5 border border-gray-100">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="font-bold text-gray-800">{{ $seance->titre }}</h3>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Active</span>
                            </div>
                            <p class="text-blue-600 text-sm font-medium mb-3">{{ $seance->matiere->nom_matiere }}</p>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p>📅 {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</p>
                                <p>🕐 {{ $seance->heure_seance }}</p>
                                <p>📍 {{ $seance->lieu }}</p>
                            </div>
                            <a href="{{ route('seances.show', $seance) }}"
                               class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                                Voir détail
                            </a>
                        </div>
                    @empty
                        <div class="col-span-3 bg-white rounded-xl shadow p-8 text-center text-gray-400">
                            <p class="text-4xl mb-2">📭</p>
                            <p>Aucune séance disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Matières disponibles -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">📚 Matières disponibles</h2>
                    <a href="{{ route('matieres.index') }}" class="text-blue-600 text-sm hover:underline">Voir toutes →</a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @forelse($matieres as $matiere)
                        <a href="{{ route('matieres.show', $matiere) }}"
                           class="bg-white rounded-xl shadow hover:shadow-md hover:border-blue-400 border border-gray-100 p-5 text-center transition group">
                            <div class="text-3xl mb-2">📖</div>
                            <p class="font-semibold text-gray-800 group-hover:text-blue-600">{{ $matiere->nom_matiere }}</p>
                            <p class="text-gray-400 text-xs mt-1">{{ $matiere->filiere }}</p>
                            <p class="text-gray-400 text-xs">Année {{ $matiere->annee }}</p>
                        </a>
                    @empty
                        <div class="col-span-4 bg-white rounded-xl shadow p-8 text-center text-gray-400">
                            <p class="text-4xl mb-2">📭</p>
                            <p>Aucune matière disponible.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

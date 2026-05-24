<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Matières</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <!-- Filtres -->
        <form method="GET" class="mb-6 flex flex-wrap gap-3 items-end">

            <!-- Filière -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Filière</label>
                <select name="filiere" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" style="min-width: 180px;">
                    <option value="">Filières</option>
                    <option value="tronc_commun" {{ request('filiere') == 'tronc_commun' ? 'selected' : '' }}>Tronc Commun</option>
                    <option value="GL" {{ request('filiere') == 'GL' ? 'selected' : '' }}>GL</option>
                    <option value="IDF" {{ request('filiere') == 'IDF' ? 'selected' : '' }}>IDF</option>
                    <option value="SSE" {{ request('filiere') == 'SSE' ? 'selected' : '' }}>SSE</option>
                    <option value="D2S" {{ request('filiere') == 'D2S' ? 'selected' : '' }}>D2S</option>
                    <option value="CSCMC" {{ request('filiere') == 'CSCMC' ? 'selected' : '' }}>CSCMC</option>
                    <option value="GD" {{ request('filiere') == 'GD' ? 'selected' : '' }}>GD</option>
                    <option value="2SCL" {{ request('filiere') == '2SCL' ? 'selected' : '' }}>2SCL</option>
                    <option value="BI&A" {{ request('filiere') == 'BI&A' ? 'selected' : '' }}>BI&A</option>
                    <option value="2IA" {{ request('filiere') == '2IA' ? 'selected' : '' }}>2IA</option>
                </select>
            </div>

            <!-- Année -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Année</label>
                <select name="annee" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" style="min-width: 140px;">
                    <option value="">Année</option>
                    <option value="1" {{ request('annee') == '1' ? 'selected' : '' }}>1ère année</option>
                    <option value="2" {{ request('annee') == '2' ? 'selected' : '' }}>2ème année</option>
                    <option value="3" {{ request('annee') == '3' ? 'selected' : '' }}>3ème année</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">&nbsp;</label>
                <button type="submit" class="text-white px-5 py-2 rounded-lg text-sm font-semibold transition"
                        style="background: #7d1426;"
                        onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    Filtrer
                </button>
            </div>

            @if(request('filiere') || request('annee'))
                <a href="{{ route('matieres.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">
                    Réinitialiser
                </a>
            @endif
        </form>

        <!-- Liste des matières -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($matieres as $matiere)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg">{{ $matiere->nom_matiere }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $matiere->filiere }}</p>
                    <p class="text-gray-500 text-sm">Année : {{ $matiere->annee }}</p>
                   
                    <a href="{{ route('matieres.show', $matiere) }}"
                       class="mt-4 inline-block text-white px-4 py-2 rounded text-sm transition"
                       style="background: #7d1426;"
                       onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        Voir les séances →
                    </a>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Aucune matière disponible pour ces filtres.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $matieres->withQueryString()->links() }}
        </div>

    </div>
</x-app-layout>

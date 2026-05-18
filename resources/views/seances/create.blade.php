<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Proposer une séance</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow p-6">

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('seances.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Titre</label>
                    <input type="text" name="titre" value="{{ old('titre') }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full border rounded px-3 py-2" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Matière</label>
                    <select name="matiere_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">Choisir une matière</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom_matiere }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Date</label>
                        <input type="date" name="date_seance" value="{{ old('date_seance') }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Heure</label>
                        <input type="time" name="heure_seance" value="{{ old('heure_seance') }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Durée (minutes)</label>
                    <input type="number" name="duree" value="{{ old('duree', 60) }}"
                           min="30" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Lieu ou lien (Meet/Zoom)</label>
                    <input type="text" name="lieu" value="{{ old('lieu') }}"
                           class="w-full border rounded px-3 py-2"
                           placeholder="Ex: Salle B204 ou https://meet.google.com/..." required>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 font-medium">
                    Soumettre la proposition
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
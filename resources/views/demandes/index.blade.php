<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Mes demandes</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">Sujet</th>
                        <th class="px-6 py-3 text-left">Description</th>
                        <th class="px-6 py-3 text-left">Date</th>
                        <th class="px-6 py-3 text-left">Statut</th>
                        <th class="px-6 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($demandes as $demande)
                        <tr>
                            <td class="px-6 py-4 font-medium">{{ $demande->sujet }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ Str::limit($demande->description, 50) }}</td>
                            <td class="px-6 py-4">{{ $demande->date_demande }}</td>
                            <td class="px-6 py-4">
                                @if($demande->statut_demande === 'en_attente')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">En attente</span>
                                @elseif($demande->statut_demande === 'acceptee')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Acceptée</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Refusée</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($demande->statut_demande === 'en_attente')
                                    <form method="POST" action="{{ route('demandes.destroy', $demande) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:underline text-xs"
                                                onclick="return confirm('Annuler cette demande ?')">
                                            Annuler
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                Aucune demande soumise.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4">{{ $demandes->links() }}</div>
        </div>
    </div>
</x-app-layout>
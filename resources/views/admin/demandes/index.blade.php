@extends('layouts.admin')
@section('title', 'Gestion des demandes')
@section('content')

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Sujet</th>
                    <th class="px-6 py-3 text-left">Étudiant</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($demandes as $demande)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $demande->sujet }}</td>
                        <td class="px-6 py-4">{{ $demande->user->name }}</td>
                        <td class="px-6 py-4">{{ $demande->date_demande }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $demande->statut_demande == 'en_attente' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $demande->statut_demande == 'acceptee' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $demande->statut_demande == 'refusee' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $demande->statut_demande }}
                            </span>
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <form method="POST" action="{{ route('admin.demandes.update', $demande) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="statut_demande" value="acceptee">
                                <button type="submit" class="text-green-600 hover:underline text-xs">Accepter</button>
                            </form>
                            <form method="POST" action="{{ route('admin.demandes.update', $demande) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="statut_demande" value="refusee">
                                <button type="submit" class="text-red-600 hover:underline text-xs">Refuser</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune demande.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $demandes->links() }}</div>
    </div>

@endsection
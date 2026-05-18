@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="flex gap-8">

    <!-- LEFT COLUMN (main content) -->
    <div class="flex-1 min-w-0">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

            <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-5" style="border-top: 4px solid #7d1426;">
                <div class="rounded-xl flex items-center justify-center text-3xl" style="background:#fce7e7; width:60px; height:60px; min-width:60px;">📅</div>
                <div class="flex-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Séances actives</p>
                    <p class="text-4xl font-extrabold text-gray-800">{{ $stats['seances_actives'] }}</p>
                </div>
                <a href="{{ route('admin.seances.index') }}" class="text-xs font-semibold self-end pb-1 transition" style="color:#7d1426;"
                   onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">Voir tout →</a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-5" style="border-top: 4px solid #92400e;">
                <div class="rounded-xl flex items-center justify-center text-3xl" style="background:#fef3c7; width:60px; height:60px; min-width:60px;">📩</div>
                <div class="flex-1">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Demandes en attente</p>
                    <p class="text-4xl font-extrabold text-gray-800">{{ $stats['demandes'] }}</p>
                </div>
                <a href="{{ route('admin.demandes.index') }}" class="text-xs font-semibold self-end pb-1 transition" style="color:#92400e;"
                   onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">Voir tout →</a>
            </div>

        </div>

        <!-- Accès rapides -->
        <h2 class="text-base font-bold text-gray-500 uppercase tracking-widest mb-4">Accès rapides</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">

            @php
                $quickLinks = [
                    ['href' => route('admin.matieres.index'),     'icon' => '📚', 'label' => 'Matières',     'sub' => 'Ajouter, modifier, supprimer', 'color' => '#dbeafe', 'border' => '#3b82f6'],
                    ['href' => route('admin.seances.index'),      'icon' => '📅', 'label' => 'Séances',      'sub' => 'Valider, refuser, supprimer',  'color' => '#fce7e7', 'border' => '#7d1426'],
                    ['href' => route('admin.demandes.index'),     'icon' => '📩', 'label' => 'Demandes',     'sub' => 'Accepter ou refuser',          'color' => '#fef9c3', 'border' => '#ca8a04'],
                    ['href' => route('admin.liens-videos.index'), 'icon' => '🎥', 'label' => 'Liens Vidéos', 'sub' => 'Ajouter ou supprimer',         'color' => '#f3e8ff', 'border' => '#9333ea'],
                ];
            @endphp

            @foreach($quickLinks as $link)
            <a href="{{ $link['href'] }}"
               class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4 transition-all duration-200"
               style="border: 2px solid transparent;"
               onmouseover="this.style.borderColor='{{ $link['border'] }}'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';"
               onmouseout="this.style.borderColor='transparent'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <div class="rounded-xl flex items-center justify-center text-3xl flex-shrink-0"
                     style="background:{{ $link['color'] }}; width:56px; height:56px;">
                    {{ $link['icon'] }}
                </div>
                <div>
                    <p class="text-base font-bold text-gray-800">{{ $link['label'] }}</p>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $link['sub'] }}</p>
                </div>
                <span class="ml-auto text-xl text-gray-300 flex-shrink-0">→</span>
            </a>
            @endforeach

        </div>
    </div>

    <!-- RIGHT COLUMN (activity feed) -->
    <div class="w-72 flex-shrink-0 flex flex-col gap-6">

        <!-- Recent Séances -->
        <div class="bg-white rounded-2xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-700 text-sm uppercase tracking-widest">Séances récentes</h3>
                <a href="{{ route('admin.seances.index') }}" class="text-xs font-semibold" style="color:#7d1426;">Tout voir</a>
            </div>
            <div class="flex flex-col gap-3">
                @forelse($recentSeances as $seance)
                <div class="flex items-start gap-3">
                    <div class="rounded-lg flex items-center justify-center text-lg flex-shrink-0"
                         style="background:#fce7e7; width:38px; height:38px;">📅</div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-700 truncate">{{ $seance->titre }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $seance->matiere->nom_matiere }} · {{ $seance->user->name }}</p>
                    </div>
                    <span class="ml-auto text-xs px-2 py-0.5 rounded-full flex-shrink-0"
                          style="{{ $seance->statut === 'active' ? 'background:#dcfce7; color:#15803d;' : 'background:#fee2e2; color:#b91c1c;' }}">
                        {{ $seance->statut }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-2">Aucune séance.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Demandes -->
        <div class="bg-white rounded-2xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-700 text-sm uppercase tracking-widest">Demandes récentes</h3>
                <a href="{{ route('admin.demandes.index') }}" class="text-xs font-semibold" style="color:#7d1426;">Tout voir</a>
            </div>
            <div class="flex flex-col gap-3">
                @forelse($recentDemandes as $demande)
                <div class="flex items-start gap-3">
                    <div class="rounded-lg flex items-center justify-center text-lg flex-shrink-0"
                         style="background:#fef9c3; width:38px; height:38px;">📩</div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-700 truncate">{{ $demande->sujet }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $demande->user->name }}</p>
                    </div>
                    <span class="ml-auto text-xs px-2 py-0.5 rounded-full flex-shrink-0"
                          style="{{ $demande->statut_demande === 'en_attente' ? 'background:#fef9c3; color:#92400e;' : ($demande->statut_demande === 'acceptee' ? 'background:#dcfce7; color:#15803d;' : 'background:#fee2e2; color:#b91c1c;') }}">
                        {{ $demande->statut_demande }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-2">Aucune demande.</p>
                @endforelse
            </div>
        </div>

        <!-- Mini stats -->
        <div class="bg-white rounded-2xl shadow-sm p-5">
            <h3 class="font-bold text-gray-700 text-sm uppercase tracking-widest mb-4">Aperçu général</h3>
            <div class="flex flex-col gap-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">👨‍🎓 Étudiants</span>
                    <span class="font-bold text-gray-800">{{ $stats['etudiants'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">📚 Matières</span>
                    <span class="font-bold text-gray-800">{{ $stats['matieres'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">📅 Séances actives</span>
                    <span class="font-bold text-gray-800">{{ $stats['seances_actives'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">📩 Demandes</span>
                    <span class="font-bold text-gray-800">{{ $stats['demandes'] }}</span>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

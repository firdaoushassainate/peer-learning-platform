<x-app-layout>
    <div class="flex" style="min-height: calc(100vh - 64px);">

        <!-- SIDEBAR -->
        <div class="flex-shrink-0" style="width: 280px;">
            <div class="text-white flex flex-col" style="background: linear-gradient(to bottom, #6b0f1a, #a01020); width: 280px; min-height: calc(100vh - 64px); position: sticky; top: 64px;">

                <!-- Logo & Welcome -->
                <div style="padding: 28px 28px 24px; border-bottom: 1px solid rgba(255,255,255,0.15); text-align: center;">
                    <img src="{{ asset('images/logo.png') }}" alt="ENSIAS Logo" style="height: 65px; width: auto; margin: 0 auto 16px;">
                    <h2 style="color: #fff; font-size: 18px; font-weight: 700; line-height: 1.3; margin: 0;">Bienvenue, {{ Auth::user()->prenom }}</h2>
                    <p style="color: rgba(255,255,255,0.6); font-size: 12px; margin-top: 6px; line-height: 1.4;">Plateforme de révision collaborative</p>
                </div>

                <!-- Action Buttons -->
                <div style="padding: 28px; display: flex; flex-direction: column; gap: 14px; flex: 1;">
                    <a href="{{ route('seances.create') }}"
                       style="display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.12); color: #fff; font-weight: 600; padding: 14px 18px; border-radius: 10px; font-size: 14px; text-decoration: none; border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s;"
                       onmouseover="this.style.background='rgba(255,255,255,0.22)'; this.style.borderColor='rgba(255,255,255,0.3)';"
                       onmouseout="this.style.background='rgba(255,255,255,0.12)'; this.style.borderColor='rgba(255,255,255,0.15)';">
                        <svg style="width:20px; height:20px; flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Proposer une séance
                    </a>
                    <a href="{{ route('demandes.create') }}"
                       style="display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.12); color: #fff; font-weight: 600; padding: 14px 18px; border-radius: 10px; font-size: 14px; text-decoration: none; border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s;"
                       onmouseover="this.style.background='rgba(255,255,255,0.22)'; this.style.borderColor='rgba(255,255,255,0.3)';"
                       onmouseout="this.style.background='rgba(255,255,255,0.12)'; this.style.borderColor='rgba(255,255,255,0.15)';">
                        <svg style="width:20px; height:20px; flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/></svg>
                        Demander une séance
                    </a>
                    <a href="{{ route('demandes.index') }}"
                       style="display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.12); color: #fff; font-weight: 600; padding: 14px 18px; border-radius: 10px; font-size: 14px; text-decoration: none; border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s;"
                       onmouseover="this.style.background='rgba(255,255,255,0.22)'; this.style.borderColor='rgba(255,255,255,0.3)';"
                       onmouseout="this.style.background='rgba(255,255,255,0.12)'; this.style.borderColor='rgba(255,255,255,0.15)';">
                        <svg style="width:20px; height:20px; flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                        Mes demandes
                    </a>
                </div>

                <!-- Logout -->
                <div style="padding: 20px 28px; border-top: 1px solid rgba(255,255,255,0.12);">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                style="width: 100%; text-align: left; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.6); background: transparent; border: none; cursor: pointer;"
                                onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.color='white';"
                                onmouseout="this.style.background='transparent'; this.style.color='rgba(255,255,255,0.6)';">
                            Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div style="flex: 1; background: #f9fafb; padding: 40px;">

            <!-- Quick Links -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
                <a href="{{ route('seances.index') }}"
                   class="bg-white rounded-2xl shadow-sm transition-all duration-200"
                   style="padding: 24px; border: 2px solid transparent; border-top: 4px solid #7d1426; text-decoration: none; display: flex; align-items: center; gap: 20px;"
                   onmouseover="this.style.borderColor='#7d1426'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';"
                   onmouseout="this.style.borderColor='transparent'; this.style.borderTopColor='#7d1426'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <div style="background:#fce7e7; width:56px; height:56px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <svg style="width:28px; height:28px; color:#7d1426;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                    </div>
                    <div>
                        <p style="font-size: 16px; font-weight: 700; color: #1f2937;">Prochaines séances</p>
                        <p style="font-size: 14px; color: #9ca3af; margin-top: 4px;">Consulter les séances à venir</p>
                    </div>
                    <span style="margin-left: auto; font-size: 20px; color: #d1d5db;">→</span>
                </a>

                <a href="{{ route('matieres.index') }}"
                   class="bg-white rounded-2xl shadow-sm transition-all duration-200"
                   style="padding: 24px; border: 2px solid transparent; border-top: 4px solid #3b82f6; text-decoration: none; display: flex; align-items: center; gap: 20px;"
                   onmouseover="this.style.borderColor='#3b82f6'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';"
                   onmouseout="this.style.borderColor='transparent'; this.style.borderTopColor='#3b82f6'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <div style="background:#dbeafe; width:56px; height:56px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <svg style="width:28px; height:28px; color:#3b82f6;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                    <div>
                        <p style="font-size: 16px; font-weight: 700; color: #1f2937;">Matières disponibles</p>
                        <p style="font-size: 14px; color: #9ca3af; margin-top: 4px;">Explorer les matières</p>
                    </div>
                    <span style="margin-left: auto; font-size: 20px; color: #d1d5db;">→</span>
                </a>
            </div>

            <!-- Prochaines séances -->
            <div id="prochaines-seances" style="margin-bottom: 40px;">
                <div class="flex justify-between items-center" style="margin-bottom: 20px;">
                    <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">Prochaines séances</h2>
                    <a href="{{ route('seances.index') }}" style="font-size: 14px; font-weight: 600; color: #7d1426; text-decoration: none;">Voir toutes →</a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                    @forelse($seances as $seance)
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition" style="padding: 24px; border: 1px solid #f3f4f6;">
                            <div class="flex justify-between items-start" style="margin-bottom: 12px;">
                                <h3 style="font-weight: 700; color: #1f2937;">{{ $seance->titre }}</h3>
                                <span style="font-size: 12px; background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 9999px;">Active</span>
                            </div>
                            <p style="font-size: 14px; font-weight: 500; color: #3b82f6; margin-bottom: 12px;">{{ $seance->matiere->nom_matiere }}</p>
                            <div style="font-size: 14px; color: #6b7280;">
                                <p style="margin-bottom: 4px;">{{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/Y') }}</p>
                                <p style="margin-bottom: 4px;">{{ $seance->heure_seance }}</p>
                                <p>{{ $seance->lieu }}</p>
                            </div>
                            <a href="{{ route('seances.show', $seance) }}"
                               style="display: block; margin-top: 16px; text-align: center; color: #fff; padding: 10px; border-radius: 8px; font-size: 14px; text-decoration: none; background: #7d1426;"
                               onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                                Voir détail
                            </a>
                        </div>
                    @empty
                        <div style="grid-column: span 3; background: #fff; border-radius: 16px; padding: 40px; text-align: center; color: #9ca3af; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                            <p>Aucune séance disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Matières disponibles -->
            <div id="matieres-disponibles">
                <div class="flex justify-between items-center" style="margin-bottom: 20px;">
                    <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">Matières disponibles</h2>
                    <a href="{{ route('matieres.index') }}" style="font-size: 14px; font-weight: 600; color: #3b82f6; text-decoration: none;">Voir toutes →</a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; grid-auto-rows: 120px;">
                    @forelse($matieres as $matiere)
                        <a href="{{ route('matieres.show', $matiere) }}"
                           class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 group"
                           style="padding: 24px; text-align: center; text-decoration: none; border: 2px solid transparent; display: flex; flex-direction: column; align-items: center; justify-content: center;"
                           onmouseover="this.style.borderColor='#3b82f6'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.borderColor='transparent'; this.style.transform='translateY(0)';">
                            <p class="group-hover:text-blue-600" style="font-weight: 600; color: #1f2937;">{{ $matiere->nom_matiere }}</p>
                            <p style="color: #9ca3af; font-size: 12px; margin-top: 4px;">{{ $matiere->filiere }}</p>
                            <p style="color: #9ca3af; font-size: 12px;">Année {{ $matiere->annee }}</p>
                        </a>
                    @empty
                        <div style="grid-column: span 4; background: #fff; border-radius: 16px; padding: 40px; text-align: center; color: #9ca3af; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                            <p>Aucune matière disponible.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

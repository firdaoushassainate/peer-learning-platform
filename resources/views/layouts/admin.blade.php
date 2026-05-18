<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin — ENSIAS</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="background:#F8F9FA;">
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 text-white flex flex-col" style="background:#7d1426;">

            <!-- Logo & titre -->
            <div class="p-6 flex flex-col items-center text-center" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
                <img src="{{ asset('images/logo.png') }}" alt="ENSIAS Logo" class="h-14 w-auto mb-3">
                <h1 class="text-base font-bold leading-tight text-white">ENSIAS — ADEI</h1>
                <p class="text-xs mt-1" style="color:rgba(255,255,255,0.55);">{{ Auth::user()->name }} {{ Auth::user()->prenom }}</p>
            </div>

            <!-- Navigation -->
            <nav class="flex flex-col p-4 gap-2 flex-1">

                @php
                    $links = [
                        ['route' => 'admin.dashboard',      'label' => 'Dashboard',     'icon' => ''],
                        ['route' => 'admin.matieres.*',     'label' => 'Matières',      'icon' => ''],
                        ['route' => 'admin.seances.*',      'label' => 'Séances',       'icon' => ''],
                        ['route' => 'admin.demandes.*',     'label' => 'Demandes',      'icon' => ''],
                        ['route' => 'admin.liens-videos.*', 'label' => 'Liens Vidéos',  'icon' => ''],
                    ];
                    $routeMap = [
                        'admin.dashboard'      => route('admin.dashboard'),
                        'admin.matieres.*'     => route('admin.matieres.index'),
                        'admin.seances.*'      => route('admin.seances.index'),
                        'admin.demandes.*'     => route('admin.demandes.index'),
                        'admin.liens-videos.*' => route('admin.liens-videos.index'),
                    ];
                @endphp

                @foreach($links as $link)
                    @php $isActive = request()->routeIs($link['route']); @endphp
                    <a href="{{ $routeMap[$link['route']] }}"
                       class="flex items-center gap-3 font-medium text-base transition-all duration-200"
                       style="
                           padding: 0.85rem 1rem;
                           border-radius: 0.75rem;
                           {{ $isActive
                               ? 'background: rgba(255,255,255,0.18); color: white; border-left: 4px solid rgba(255,255,255,0.9); box-shadow: 0 0 12px rgba(255,255,255,0.08);'
                               : 'color: rgba(255,255,255,0.72); border-left: 4px solid transparent;'
                           }}
                       "
                       onmouseover="if(!{{ $isActive ? 'true' : 'false' }}) { this.style.background='rgba(255,255,255,0.1)'; this.style.color='white'; }"
                       onmouseout="if(!{{ $isActive ? 'true' : 'false' }}) { this.style.background='transparent'; this.style.color='rgba(255,255,255,0.72)'; }">
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach

            </nav>

            <!-- Logout -->
            <div class="p-4" style="border-top: 1px solid rgba(255,255,255,0.12);">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left flex items-center gap-3 px-4 py-3 rounded-lg text-base font-medium transition-all duration-200"
                            style="color:rgba(255,255,255,0.6);"
                            onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.color='white';"
                            onmouseout="this.style.background='transparent'; this.style.color='rgba(255,255,255,0.6)';">
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Top Header -->
            <header class="shadow-sm px-8 py-5 flex items-center justify-between relative overflow-hidden"
                    style="background: #fff; background-image: radial-gradient(ellipse at 0% 50%, rgba(125,20,38,0.14) 0%, transparent 55%), radial-gradient(ellipse at 100% 50%, rgba(59,130,246,0.11) 0%, transparent 50%), radial-gradient(ellipse at 50% 100%, rgba(147,51,234,0.09) 0%, transparent 55%);">
                <div class="relative z-10">
                    <h2 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Bonjour, <span class="font-semibold" style="color:#7d1426;">{{ Auth::user()->name }}</span> 👋 — Bienvenue sur le panneau d'administration</p>
                </div>
                <span class="relative z-10 text-sm font-semibold px-4 py-1.5 rounded-full text-white" style="background:#7d1426;">
                    Admin
                </span>
            </header>

            <!-- Flash messages -->
            <div class="px-8 pt-4">
                @if(session('success'))
                    <div class="mb-2 px-4 py-3 rounded-lg text-white text-sm" style="background:#15803d;">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-2 px-4 py-3 rounded-lg text-white text-sm" style="background:#b91c1c;">
                        ❌ {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

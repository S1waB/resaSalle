<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RésaSalle — Prototype Basse Fidélité</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col font-sans">
    <!-- En-tête basse fidélité -->
    <header class="bg-white border-b-2 border-gray-300">
        <div class="max-w-4xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('rooms.index') }}" class="text-xl font-bold tracking-tight text-gray-900">
                    [RésaSalle]
                </a>
                <span class="ml-2 text-xs uppercase tracking-wider bg-gray-200 text-gray-700 px-2 py-0.5 rounded">
                    Prototype Sprint 1
                </span>
            </div>
            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('rooms.index') }}"
                   class="px-3 py-1.5 rounded border {{ request()->routeIs('rooms.index') ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Salles libres
                </a>
                <a href="{{ route('reservations.index') }}"
                   class="px-3 py-1.5 rounded border {{ request()->routeIs('reservations.index') ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Mes réservations
                </a>
                <form action="{{ route('demo.reset') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">
                        Réinitialiser démo
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 p-4 bg-white border-2 border-gray-800 rounded">
                <p class="font-semibold text-gray-900">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-white border-2 border-red-600 rounded">
                <p class="font-semibold text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-300 py-3 text-center text-xs text-gray-500">
        RésaSalle — Maquette basse fidélité (données fictives en session)
    </footer>
</body>
</html>

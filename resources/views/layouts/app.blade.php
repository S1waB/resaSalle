<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RésaSalle — Réservation de salles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col font-sans antialiased">
    <!-- Navbar style CoWork -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('home.index') }}" class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-slate-900">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-purple-600 text-white text-sm font-bold">
                    R
                </span>
                <span>RésaSalle</span>
            </a>

            <!-- Nav Links -->
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('home.index') }}"
                   class="hover:text-purple-700 transition {{ request()->routeIs('home.index') ? 'text-purple-700 font-semibold' : '' }}">
                    Accueil
                </a>
                <a href="{{ route('rooms.index') }}"
                   class="hover:text-purple-700 transition {{ request()->routeIs('rooms.index') ? 'text-purple-700 font-semibold' : '' }}">
                    Salles libres
                </a>
                @if (auth()->check())
                    <a href="{{ route('reservations.index') }}"
                       class="hover:text-purple-700 transition {{ request()->routeIs('reservations.index') ? 'text-purple-700 font-semibold' : '' }}">
                        Mes réservations
                    </a>
                @endif
                @if (auth()->check() && auth()->user()->role === 'responsable')
                    <a href="{{ route('admin.users') }}"
                       class="hover:text-purple-700 transition {{ request()->routeIs('admin.*') ? 'text-purple-700 font-semibold' : '' }}">
                        Admin &amp; Journal
                    </a>
                @endif
            </nav>

            <!-- Right Auth Pills -->
            <div class="flex items-center gap-2.5 text-sm font-semibold">
                @if (auth()->check())
                    <span class="hidden sm:inline-block text-xs text-slate-500 mr-1">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700 transition text-xs sm:text-sm">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full border border-slate-200 text-slate-700 bg-white hover:border-purple-300 hover:text-purple-700 transition text-xs sm:text-sm">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700 transition text-xs sm:text-sm">
                        S'inscrire
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Flash messages -->
    @if (session('success') || session('error'))
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 pt-5">
            @if (session('success'))
                <div class="p-4 bg-white border-l-4 border-purple-600 rounded-xl shadow-sm flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-100 text-purple-700 text-xs font-bold">✓</span>
                    <p class="font-medium text-slate-800 text-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-white border-l-4 border-rose-500 rounded-xl shadow-sm flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold">!</span>
                    <p class="font-medium text-rose-700 text-sm">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Contenu principal -->
    <main class="flex-1">
        @if (request()->routeIs('home.index'))
            @yield('content')
        @else
            <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 py-8">
                @yield('content')
            </div>
        @endif
    </main>

    <!-- Footer sombre style CoWork -->
    <footer class="bg-purple-950 text-white mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 border-b border-purple-900">
            <div class="space-y-2">
                <div class="text-xl font-extrabold tracking-tight">RésaSalle</div>
                <p class="text-xs text-purple-200/80">
                    Votre espace de travail à la bibliothèque universitaire.
                </p>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-purple-300 mb-3">Explorer</div>
                <ul class="space-y-2 text-sm text-purple-100/80">
                    <li><a href="{{ route('rooms.index') }}" class="hover:text-white">Salles libres</a></li>
                    <li><a href="{{ route('reservations.index') }}" class="hover:text-white">Mes réservations</a></li>
                </ul>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-purple-300 mb-3">Compte</div>
                <ul class="space-y-2 text-sm text-purple-100/80">
                    <li><a href="{{ route('login') }}" class="hover:text-white">Connexion</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">S'inscrire</a></li>
                </ul>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-purple-300 mb-3">Prototype</div>
                <p class="text-xs text-purple-200/70">
                    Sprint 1 — Données fictives en session.
                </p>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between text-xs text-purple-300/70">
            <span>© {{ date('Y') }} RésaSalle • Bibliothèque Universitaire</span>
            <span>Prototype Scrum</span>
        </div>
    </footer>
</body>
</html>

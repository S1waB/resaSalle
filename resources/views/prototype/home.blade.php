@extends('layouts.app')

@section('content')
<!-- Section Hero sombre avec carte blanche flottante à gauche + image à droite (style CoWork) -->
<section class="bg-purple-950 py-10 sm:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <!-- Carte de recherche blanche -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 shadow-xl space-y-5">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-widest text-purple-600">
                    Bibliothèque • 12 Salles de travail
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight mt-2">
                    Trouvez votre <span class="text-purple-600">salle libre.</span>
                </h1>
                <p class="text-sm text-slate-600 mt-2">
                    Réservez une salle en moins d'une minute et confirmez votre arrivée dès votre entrée.
                </p>
            </div>

            <form action="{{ route('rooms.index') }}" method="GET" class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="border border-slate-200 rounded-2xl px-3.5 py-2.5">
                        <label for="home_date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Date</label>
                        <input type="date" id="home_date" name="date" value="{{ date('Y-m-d') }}"
                               class="w-full text-sm font-medium text-slate-800 bg-transparent focus:outline-none">
                    </div>
                    <div class="border border-slate-200 rounded-2xl px-3.5 py-2.5">
                        <label for="home_slot" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Créneau</label>
                        <select id="home_slot" name="slot" class="w-full text-sm font-medium text-slate-800 bg-transparent focus:outline-none">
                            <option value="09:00-10:00">09:00-10:00</option>
                            <option value="10:00-11:00">10:00-11:00</option>
                            <option value="11:00-12:00">11:00-12:00</option>
                            <option value="14:00-15:00">14:00-15:00</option>
                            <option value="15:00-16:00">15:00-16:00</option>
                            <option value="16:00-17:00">16:00-17:00</option>
                        </select>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-purple-600 text-white py-3.5 rounded-full text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
                    Rechercher une salle libre
                </button>
            </form>

            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 pt-1">
                <span>✓ 12 salles disponibles</span>
                <span>✓ Confirmation en 15 min</span>
                <span>✓ Gratuit pour étudiants</span>
            </div>
        </div>

        <!-- Image Hero -->
        <div class="lg:col-span-7 relative rounded-3xl overflow-hidden shadow-2xl min-h-[300px] sm:min-h-[400px]">
            <img src="{{ asset('images/hero-library.jpg') }}"
                 alt="Salle de travail universitaire RésaSalle"
                 class="w-full h-full object-cover absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-t from-purple-950/70 via-transparent to-transparent"></div>
            <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between text-white">
                <div>
                    <div class="text-xs uppercase tracking-wider text-purple-200 font-semibold">Bibliothèque Universitaire</div>
                    <div class="text-lg font-bold">Espaces calmes &amp; connectés</div>
                </div>
                <a href="{{ route('rooms.index') }}"
                   class="px-4 py-2 rounded-full bg-white text-purple-900 text-xs font-bold hover:bg-purple-50 transition">
                    Voir les salles →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section "Comment ça marche" (3 cartes numérotées style CoWork) -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <div class="text-xs font-semibold uppercase tracking-widest text-purple-600">Comment ça marche</div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
            Réserver une salle n'a jamais été aussi simple
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative">
            <div class="flex items-center justify-between mb-5">
                <span class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-sm">
                    🔍
                </span>
                <span class="text-3xl font-extrabold text-slate-100">01</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Cherchez</h3>
            <p class="text-sm text-slate-600 mt-2">
                Choisissez votre date et votre créneau horaire pour voir uniquement les salles libres parmi les 12.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative">
            <div class="flex items-center justify-between mb-5">
                <span class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-sm">
                    📅
                </span>
                <span class="text-3xl font-extrabold text-slate-100">02</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Réservez</h3>
            <p class="text-sm text-slate-600 mt-2">
                Vérifiez le récapitulatif et validez votre réservation en un clic, sans risque de double réservation.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative">
            <div class="flex items-center justify-between mb-5">
                <span class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-sm">
                    ✓
                </span>
                <span class="text-3xl font-extrabold text-slate-100">03</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Confirmez</h3>
            <p class="text-sm text-slate-600 mt-2">
                Confirmez votre arrivée dans les 15 minutes suivant le début du créneau pour passer en statut « Occupée ».
            </p>
        </div>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('rooms.index') }}"
           class="inline-block px-7 py-3.5 rounded-full bg-purple-600 text-white text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
            Trouver ma salle
        </a>
    </div>
</section>
@endsection

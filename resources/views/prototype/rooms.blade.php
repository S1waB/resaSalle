@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- En-tête de page -->
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Salles libres</h1>
        <p class="text-sm text-slate-600 mt-1">
            Choisissez une date et un créneau pour afficher les salles disponibles parmi les 12 salles de la bibliothèque.
        </p>
    </div>

    <!-- Barre de démonstration -->
    <div class="bg-purple-100/70 border border-purple-200 p-3.5 rounded-xl flex flex-wrap items-center justify-between gap-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-purple-800">
            Commandes de démonstration
        </span>
        <form action="{{ route('demo.no-rooms') }}" method="POST">
            @csrf
            <button type="submit"
                    class="text-xs font-semibold px-3.5 py-1.5 rounded-lg transition {{ $simulateNoRooms ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-purple-700 border border-purple-300 hover:bg-purple-50' }}">
                {{ $simulateNoRooms ? 'Désactiver : aucune salle libre' : 'Simuler : aucune salle libre' }}
            </button>
        </form>
    </div>

    <!-- Filtres Date & Créneau -->
    <form action="{{ route('rooms.index') }}" method="GET" class="bg-white border border-purple-100 p-5 rounded-2xl shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Date</label>
                <input type="date" id="date" name="date" value="{{ $selectedDate }}"
                       class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>
            <div>
                <label for="slot" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Créneau</label>
                <select id="slot" name="slot"
                        class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    @foreach ($slots as $slot)
                        <option value="{{ $slot }}" {{ $selectedSlot === $slot ? 'selected' : '' }}>
                            {{ $slot }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit"
                        class="w-full bg-purple-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
                    Rechercher
                </button>
            </div>
        </div>
    </form>

    <!-- Résultats -->
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <h2 class="text-base font-bold text-slate-900">
                Salles disponibles
                <span class="ml-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700">
                    {{ count($freeRooms) }} / 12
                </span>
            </h2>
            <span class="text-xs font-medium text-slate-500">
                {{ $selectedDate }} • {{ $selectedSlot }}
            </span>
        </div>

        @if (count($freeRooms) === 0)
            <div class="p-8 border-2 border-dashed border-purple-200 rounded-2xl text-center bg-purple-50/40">
                <p class="font-semibold text-slate-800">Aucune salle libre pour ce créneau.</p>
                <p class="text-sm text-slate-500 mt-1">
                    Essayez une autre date ou un autre créneau horaire.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($freeRooms as $room)
                    <div class="border border-purple-100 rounded-2xl p-4 flex flex-col justify-between gap-4 bg-white hover:border-purple-300 hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="font-bold text-slate-900 text-base">{{ $room['name'] }}</div>
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-purple-50 text-purple-700">
                                    Libre
                                </span>
                            </div>
                            <div class="text-sm text-slate-600 mt-1">Capacité : {{ $room['capacity'] }} places</div>
                        </div>
                        <div class="pt-3 border-t border-purple-50 flex items-center justify-between gap-2">
                            <span class="text-xs text-slate-500">{{ $selectedSlot }}</span>
                            <a href="{{ route('reserve.show', ['room_id' => $room['id'], 'date' => $selectedDate, 'slot' => $selectedSlot]) }}"
                               class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700 transition shadow-sm">
                                Réserver
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

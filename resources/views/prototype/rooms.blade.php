@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Titre -->
    <div class="bg-white border-2 border-gray-300 p-4 rounded">
        <h1 class="text-lg font-bold">US01 — Voir les salles libres</h1>
        <p class="text-sm text-gray-600 mt-1">
            Choisissez une date et un créneau pour afficher les salles disponibles parmi les 12 salles de la bibliothèque.
        </p>
    </div>

    <!-- Barre de démonstration -->
    <div class="bg-gray-200 border border-dashed border-gray-400 p-3 rounded flex flex-wrap items-center justify-between gap-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-700">
            Commandes de démonstration
        </span>
        <form action="{{ route('demo.no-rooms') }}" method="POST">
            @csrf
            <button type="submit"
                    class="text-xs px-3 py-1.5 rounded border {{ $simulateNoRooms ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-800 border-gray-400 hover:bg-gray-50' }}">
                {{ $simulateNoRooms ? 'Désactiver : aucune salle libre' : 'Simuler : aucune salle libre' }}
            </button>
        </form>
    </div>

    <!-- Filtres Date & Créneau -->
    <form action="{{ route('rooms.index') }}" method="GET" class="bg-white border-2 border-gray-300 p-4 rounded">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" id="date" name="date" value="{{ $selectedDate }}"
                       class="w-full border border-gray-400 rounded px-3 py-2 text-sm bg-white">
            </div>
            <div>
                <label for="slot" class="block text-sm font-medium text-gray-700 mb-1">Créneau</label>
                <select id="slot" name="slot" class="w-full border border-gray-400 rounded px-3 py-2 text-sm bg-white">
                    @foreach ($slots as $slot)
                        <option value="{{ $slot }}" {{ $selectedSlot === $slot ? 'selected' : '' }}>
                            {{ $slot }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit"
                        class="w-full bg-gray-900 text-white px-4 py-2 rounded text-sm font-medium hover:bg-gray-800">
                    Rechercher
                </button>
            </div>
        </div>
    </form>

    <!-- Résultats -->
    <div class="bg-white border-2 border-gray-300 p-4 rounded">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold">
                Salles libres ({{ count($freeRooms) }} / 12)
            </h2>
            <span class="text-xs text-gray-600">
                {{ $selectedDate }} • {{ $selectedSlot }}
            </span>
        </div>

        @if (count($freeRooms) === 0)
            <div class="p-6 border-2 border-dashed border-gray-300 rounded text-center">
                <p class="font-semibold text-gray-800">Aucune salle libre pour ce créneau.</p>
                <p class="text-sm text-gray-600 mt-1">
                    Essayez une autre date ou un autre créneau horaire.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach ($freeRooms as $room)
                    <div class="border border-gray-300 rounded p-3 flex flex-col justify-between gap-2 bg-gray-50">
                        <div>
                            <div class="font-bold text-gray-900">{{ $room['name'] }}</div>
                            <div class="text-sm text-gray-600">Capacité : {{ $room['capacity'] }} places</div>
                        </div>
                        <div class="pt-2 border-t border-gray-200 flex items-center justify-between gap-2">
                            <span class="text-xs text-gray-500">Libre sur {{ $selectedSlot }}</span>
                            <a href="{{ route('reserve.show', ['room_id' => $room['id'], 'date' => $selectedDate, 'slot' => $selectedSlot]) }}"
                               class="text-xs font-semibold px-3 py-1.5 rounded bg-gray-900 text-white hover:bg-gray-800">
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

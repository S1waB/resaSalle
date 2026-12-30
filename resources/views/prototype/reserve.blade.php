@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto space-y-6">
    <div class="bg-white border-2 border-gray-300 p-4 rounded">
        <h1 class="text-lg font-bold">US02 — Récapitulatif de la réservation</h1>
        <p class="text-sm text-gray-600 mt-1">
            Vérifiez les informations ci-dessous avant de valider votre réservation.
        </p>
    </div>

    <div class="bg-white border-2 border-gray-300 p-5 rounded space-y-4">
        <div class="border-b border-gray-200 pb-3">
            <div class="text-xs uppercase text-gray-500">Salle sélectionnée</div>
            <div class="text-lg font-bold text-gray-900">{{ $room['name'] }}</div>
            <div class="text-sm text-gray-600">Capacité : {{ $room['capacity'] }} places</div>
        </div>

        <div class="grid grid-cols-2 gap-4 border-b border-gray-200 pb-3">
            <div>
                <div class="text-xs uppercase text-gray-500">Date</div>
                <div class="font-semibold text-gray-900">{{ $date }}</div>
            </div>
            <div>
                <div class="text-xs uppercase text-gray-500">Créneau</div>
                <div class="font-semibold text-gray-900">{{ $slot }}</div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <form action="{{ route('reserve.store') }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room['id'] }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="slot" value="{{ $slot }}">
                <button type="submit"
                        class="w-full bg-gray-900 text-white px-4 py-2.5 rounded text-sm font-semibold hover:bg-gray-800">
                    Confirmer la réservation
                </button>
            </form>
            <a href="{{ route('rooms.index', ['date' => $date, 'slot' => $slot]) }}"
               class="text-center px-4 py-2.5 rounded border border-gray-400 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Retour
            </a>
        </div>
    </div>
</div>
@endsection

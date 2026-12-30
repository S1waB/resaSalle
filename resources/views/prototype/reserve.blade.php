@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto space-y-6">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Récapitulatif de la réservation</h1>
        <p class="text-sm text-slate-600 mt-1">
            Vérifiez les informations ci-dessous avant de valider votre réservation.
        </p>
    </div>

    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm space-y-5">
        <div class="border-b border-purple-100 pb-4">
            <div class="text-xs font-semibold uppercase tracking-wider text-purple-600">Salle sélectionnée</div>
            <div class="text-lg font-bold text-slate-900 mt-1">{{ $room['name'] }}</div>
            <div class="text-sm text-slate-600">Capacité : {{ $room['capacity'] }} places</div>
        </div>

        <div class="grid grid-cols-2 gap-4 border-b border-purple-100 pb-4">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date</div>
                <div class="font-semibold text-slate-900 mt-0.5">{{ $date }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Créneau</div>
                <div class="font-semibold text-slate-900 mt-0.5">{{ $slot }}</div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-1">
            <form action="{{ route('reserve.store') }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room['id'] }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="slot" value="{{ $slot }}">
                <button type="submit"
                        class="w-full bg-purple-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
                    Confirmer la réservation
                </button>
            </form>
            <a href="{{ route('rooms.index', ['date' => $date, 'slot' => $slot]) }}"
               class="text-center px-4 py-2.5 rounded-xl border border-purple-200 text-sm font-medium text-purple-700 bg-white hover:bg-purple-50 transition">
                Retour
            </a>
        </div>
    </div>
</div>
@endsection

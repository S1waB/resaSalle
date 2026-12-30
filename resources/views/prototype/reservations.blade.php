@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border-2 border-gray-300 p-4 rounded">
        <h1 class="text-lg font-bold">US03 — Mes réservations &amp; Confirmation d'arrivée</h1>
        <p class="text-sm text-gray-600 mt-1">
            La confirmation d'arrivée est possible dès le début du créneau pendant 15 minutes. Passé ce délai, la réservation devient « Expirée ».
        </p>
    </div>

    <!-- Barre de démonstration du temps -->
    <div class="bg-gray-200 border border-dashed border-gray-400 p-3 rounded space-y-2">
        <div class="text-xs font-semibold uppercase tracking-wider text-gray-700">
            Simulation du temps (démonstration)
        </div>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="before">
                <button type="submit"
                        class="text-xs px-3 py-1.5 rounded border {{ $timePhase === 'before' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-800 border-gray-400 hover:bg-gray-50' }}">
                    Avant le créneau
                </button>
            </form>
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="within_15">
                <button type="submit"
                        class="text-xs px-3 py-1.5 rounded border {{ $timePhase === 'within_15' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-800 border-gray-400 hover:bg-gray-50' }}">
                    Dans les 15 min (arrivée possible)
                </button>
            </form>
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="after_15">
                <button type="submit"
                        class="text-xs px-3 py-1.5 rounded border {{ $timePhase === 'after_15' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-800 border-gray-400 hover:bg-gray-50' }}">
                    Après 15 min (expiration)
                </button>
            </form>
        </div>
    </div>

    <!-- Liste des réservations -->
    <div class="bg-white border-2 border-gray-300 p-4 rounded">
        <h2 class="text-base font-bold mb-4">Réservations en session ({{ count($reservations) }})</h2>

        @if (count($reservations) === 0)
            <div class="p-6 border-2 border-dashed border-gray-300 rounded text-center">
                <p class="font-semibold text-gray-800">Aucune réservation pour le moment.</p>
                <a href="{{ route('rooms.index') }}" class="inline-block mt-2 text-sm underline text-gray-700">
                    Voir les salles libres
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($reservations as $res)
                    <div class="border border-gray-300 rounded p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-900">{{ $res['room_name'] }}</span>
                                <span class="text-xs px-2 py-0.5 rounded border font-semibold
                                    {{ $res['status'] === 'Occupée' ? 'bg-gray-900 text-white border-gray-900' : ($res['status'] === 'Expirée' ? 'bg-gray-200 text-gray-600 border-gray-400' : 'bg-white text-gray-800 border-gray-400') }}">
                                    {{ $res['status'] }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                {{ $res['date'] }} • {{ $res['slot'] }} • {{ $res['capacity'] }} places
                            </div>
                        </div>

                        <div>
                            @if ($res['status'] === 'Réservée')
                                @if ($timePhase === 'within_15')
                                    <form action="{{ route('reservations.confirm', $res['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full sm:w-auto px-4 py-2 rounded bg-gray-900 text-white text-xs font-semibold hover:bg-gray-800">
                                            Confirmer mon arrivée
                                        </button>
                                    </form>
                                @elseif ($timePhase === 'before')
                                    <span class="text-xs text-gray-500 italic">
                                        Confirmation disponible au début du créneau
                                    </span>
                                @endif
                            @elseif ($res['status'] === 'Occupée')
                                <span class="text-xs font-semibold text-gray-700">Arrivée confirmée</span>
                            @else
                                <span class="text-xs text-gray-500">Délai de 15 min dépassé</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

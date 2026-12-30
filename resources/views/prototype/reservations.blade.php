@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Mes réservations &amp; Confirmation d'arrivée</h1>
        <p class="text-sm text-slate-600 mt-1">
            La confirmation d'arrivée est possible dès le début du créneau pendant 15 minutes. Passé ce délai, la réservation devient « Expirée ».
        </p>
    </div>

    <!-- Barre de démonstration du temps -->
    <div class="bg-purple-100/70 border border-purple-200 p-4 rounded-xl space-y-2.5">
        <div class="text-xs font-semibold uppercase tracking-wider text-purple-800">
            Simulation du temps (démonstration)
        </div>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="before">
                <button type="submit"
                        class="text-xs font-semibold px-3.5 py-1.5 rounded-lg transition {{ $timePhase === 'before' ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-purple-700 border border-purple-300 hover:bg-purple-50' }}">
                    Avant le créneau
                </button>
            </form>
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="within_15">
                <button type="submit"
                        class="text-xs font-semibold px-3.5 py-1.5 rounded-lg transition {{ $timePhase === 'within_15' ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-purple-700 border border-purple-300 hover:bg-purple-50' }}">
                    Dans les 15 min (arrivée possible)
                </button>
            </form>
            <form action="{{ route('demo.time') }}" method="POST">
                @csrf
                <input type="hidden" name="phase" value="after_15">
                <button type="submit"
                        class="text-xs font-semibold px-3.5 py-1.5 rounded-lg transition {{ $timePhase === 'after_15' ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-purple-700 border border-purple-300 hover:bg-purple-50' }}">
                    Après 15 min (expiration)
                </button>
            </form>
        </div>
    </div>

    <!-- Liste des réservations -->
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">
            Réservations en session
            <span class="ml-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700">
                {{ count($reservations) }}
            </span>
        </h2>

        @if (count($reservations) === 0)
            <div class="p-8 border-2 border-dashed border-purple-200 rounded-2xl text-center bg-purple-50/40">
                <p class="font-semibold text-slate-800">Aucune réservation pour le moment.</p>
                <a href="{{ route('rooms.index') }}" class="inline-block mt-2 text-sm font-semibold text-purple-700 hover:underline">
                    Voir les salles libres →
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($reservations as $res)
                    <div class="border border-purple-100 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white hover:border-purple-200 transition">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <span class="font-bold text-slate-900">{{ $res['room_name'] }}</span>
                                <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold
                                    {{ $res['status'] === 'Occupée' ? 'bg-purple-600 text-white' : ($res['status'] === 'Expirée' ? 'bg-slate-200 text-slate-600' : 'bg-purple-100 text-purple-700') }}">
                                    {{ $res['status'] }}
                                </span>
                            </div>
                            <div class="text-sm text-slate-600 mt-1">
                                {{ $res['date'] }} • {{ $res['slot'] }} • {{ $res['capacity'] }} places
                            </div>
                        </div>

                        <div>
                            @if ($res['status'] === 'Réservée')
                                @if ($timePhase === 'within_15')
                                    <form action="{{ route('reservations.confirm', $res['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full sm:w-auto px-4 py-2 rounded-xl bg-purple-600 text-white text-xs font-semibold hover:bg-purple-700 transition shadow-sm">
                                            Confirmer mon arrivée
                                        </button>
                                    </form>
                                @elseif ($timePhase === 'before')
                                    <span class="text-xs text-slate-500 italic">
                                        Confirmation disponible au début du créneau
                                    </span>
                                @endif
                            @elseif ($res['status'] === 'Occupée')
                                <span class="text-xs font-semibold text-purple-700">Arrivée confirmée</span>
                            @else
                                <span class="text-xs text-slate-500">Délai de 15 min dépassé</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Journal des actions</h1>
            <p class="text-sm text-slate-600 mt-1">
                Historique des actions (auteur, date, heure), consultable uniquement par le Responsable.
            </p>
        </div>
        <a href="{{ route('admin.users') }}"
           class="px-4 py-2 rounded-xl border border-purple-200 text-purple-700 bg-white text-sm font-semibold hover:bg-purple-50 transition">
            ← Retour aux utilisateurs
        </a>
    </div>

    <div class="bg-white border border-purple-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-purple-50 text-purple-800 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Date</th>
                        <th class="px-5 py-3.5">Heure</th>
                        <th class="px-5 py-3.5">Auteur</th>
                        <th class="px-5 py-3.5">Rôle</th>
                        <th class="px-5 py-3.5">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @foreach ($logs as $log)
                        <tr class="hover:bg-purple-50/40">
                            <td class="px-5 py-3 text-slate-700 whitespace-nowrap">{{ $log->action_date }}</td>
                            <td class="px-5 py-3 text-slate-700 whitespace-nowrap font-mono text-xs">{{ $log->action_time }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $log['author'] }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700">
                                    {{ $log['role'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-700">{{ $log['action'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

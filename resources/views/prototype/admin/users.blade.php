@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Gestion des utilisateurs &amp; rôles</h1>
            <p class="text-sm text-slate-600 mt-1">
                Espace réservé au Responsable. Modifiez les rôles des utilisateurs en session.
            </p>
        </div>
        <a href="{{ route('admin.logs') }}"
           class="px-4 py-2 rounded-xl bg-purple-600 text-white text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
            Consulter le journal des actions
        </a>
    </div>

    <div class="bg-white border border-purple-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-purple-50 text-purple-800 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Nom</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Rôle actuel</th>
                        <th class="px-5 py-3.5">Modifier le rôle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @foreach ($users as $u)
                        <tr class="hover:bg-purple-50/40">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $u['name'] }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $u['email'] }}</td>
                            <td class="px-5 py-3.5">
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700">
                                    {{ $roles[$u['role']] ?? $u['role'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.users.role', $u['id']) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <select name="role" class="border border-purple-200 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                        @foreach ($roles as $key => $label)
                                            <option value="{{ $key }}" {{ $u['role'] === $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-purple-600 text-white text-xs font-semibold hover:bg-purple-700 transition">
                                        Enregistrer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

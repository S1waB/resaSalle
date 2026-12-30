@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Inscription</h1>
        <p class="text-sm text-slate-600 mt-1">
            Créez un compte fictif en session et choisissez votre rôle.
        </p>

        <form action="{{ route('register.post') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nom complet</label>
                <input type="text" id="name" name="name" required
                       class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                <input type="email" id="email" name="email" required
                       class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Mot de passe</label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Rôle</label>
                <select id="role" name="role"
                        class="w-full border border-purple-200 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="w-full bg-purple-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
                Créer mon compte
            </button>
        </form>

        <p class="text-xs text-slate-500 mt-4 text-center">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="text-purple-700 font-semibold hover:underline">Se connecter</a>
        </p>
    </div>
</div>
@endsection

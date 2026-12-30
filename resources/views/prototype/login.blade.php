@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto space-y-6">
    <div class="bg-white border border-purple-100 p-6 rounded-2xl shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Connexion</h1>
        <p class="text-sm text-slate-600 mt-1">
            Connectez-vous avec un compte de test ou vos identifiants créés.
        </p>

        <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
            @csrf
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
            <button type="submit"
                    class="w-full bg-purple-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-sm">
                Se connecter
            </button>
        </form>

        <p class="text-xs text-slate-500 mt-4 text-center">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-purple-700 font-semibold hover:underline">S'inscrire</a>
        </p>
    </div>

    <!-- Comptes fictifs pour les tests -->
    <div class="bg-purple-50 border border-purple-200 p-4 rounded-2xl space-y-2">
        <div class="text-xs font-semibold uppercase tracking-wider text-purple-800">
            Comptes fictifs de test (mot de passe : <code class="bg-white px-1.5 py-0.5 rounded">password</code>)
        </div>
        <div class="space-y-1.5 text-xs text-slate-700">
            @foreach ($demoUsers as $u)
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-purple-100">
                    <span><strong>{{ $u['email'] }}</strong></span>
                    <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 font-semibold">
                        {{ $roles[$u['role']] ?? $u['role'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

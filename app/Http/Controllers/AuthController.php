<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public const ROLES = [
        'etudiant' => 'Étudiant',
        'accueil' => 'Agent d\'accueil',
        'responsable' => 'Responsable',
    ];

    /**
     * Ajoute une entrée dans le journal des actions (base de données).
     */
    public static function logAction(Request $request, string $action, ?User $user = null): void
    {
        $actor = $user ?? Auth::user();

        AuditLog::create([
            'author' => $actor ? $actor->name : 'Visiteur anonyme',
            'role' => $actor ? (self::ROLES[$actor->role] ?? $actor->role) : 'Visiteur',
            'action' => $action,
            'action_date' => date('Y-m-d'),
            'action_time' => date('H:i:s'),
        ]);
    }

    /**
     * Page d'accueil : présentation des services, accès connexion/inscription.
     */
    public function home()
    {
        return view('prototype.home', [
            'authUser' => Auth::user(),
            'roles' => self::ROLES,
        ]);
    }

    public function showLogin()
    {
        return view('prototype.login', [
            'demoUsers' => User::orderBy('id')->get(),
            'roles' => self::ROLES,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = [
            'email' => trim((string) $request->input('email')),
            'password' => (string) $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            self::logAction($request, "Connexion réussie ({$user->email})", $user);

            return redirect()->route('home.index')->with('success', "Bienvenue, {$user->name} !");
        }

        return redirect()->route('login')->with('error', 'Identifiants invalides.');
    }

    public function showRegister()
    {
        return view('prototype.register', [
            'roles' => self::ROLES,
        ]);
    }

    public function register(Request $request)
    {
        $name = trim((string) $request->input('name'));
        $email = trim((string) $request->input('email'));
        $password = (string) $request->input('password');
        $role = (string) $request->input('role', 'etudiant');

        if ($name === '' || $email === '' || $password === '' || !array_key_exists($role, self::ROLES)) {
            return redirect()->route('register')->with('error', 'Veuillez remplir tous les champs correctement.');
        }

        if (User::where('email', $email)->exists()) {
            return redirect()->route('register')->with('error', 'Cet email est déjà utilisé.');
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        self::logAction($request, "Inscription et connexion ({$email}, rôle : " . self::ROLES[$role] . ')', $user);

        return redirect()->route('home.index')->with('success', "Compte créé ! Bienvenue, {$name}.");
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            self::logAction($request, "Déconnexion ({$user->email})", $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.index')->with('success', 'Vous êtes déconnecté.');
    }

    /**
     * Gestion des utilisateurs (réservé au Responsable).
     */
    public function usersIndex()
    {
        $authUser = Auth::user();

        if (!$authUser || $authUser->role !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : réservé au Responsable.');
        }

        return view('prototype.admin.users', [
            'users' => User::orderBy('id')->get(),
            'roles' => self::ROLES,
            'authUser' => $authUser,
        ]);
    }

    public function updateUserRole(Request $request, int $id)
    {
        $authUser = Auth::user();

        if (!$authUser || $authUser->role !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : réservé au Responsable.');
        }

        $newRole = (string) $request->input('role');
        if (!array_key_exists($newRole, self::ROLES)) {
            return redirect()->route('admin.users')->with('error', 'Rôle invalide.');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.users')->with('error', 'Utilisateur introuvable.');
        }

        $oldRole = self::ROLES[$user->role] ?? $user->role;
        $user->role = $newRole;
        $user->save();

        self::logAction($request, "Modification du rôle de {$user->name} ({$oldRole} → " . self::ROLES[$newRole] . ')');

        return redirect()->route('admin.users')->with('success', "Rôle de {$user->name} mis à jour.");
    }

    /**
     * Journal des actions (consultable uniquement par le Responsable).
     */
    public function logsIndex()
    {
        $authUser = Auth::user();

        if (!$authUser || $authUser->role !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : le journal des actions est réservé au Responsable.');
        }

        return view('prototype.admin.logs', [
            'logs' => AuditLog::orderByDesc('id')->get(),
            'authUser' => $authUser,
        ]);
    }
}

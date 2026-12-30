<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public const ROLES = [
        'etudiant' => 'Étudiant',
        'accueil' => 'Agent d\'accueil',
        'responsable' => 'Responsable',
    ];

    /**
     * Initialise les utilisateurs fictifs et le journal d'actions en session.
     */
    public static function initAuthSession(Request $request): void
    {
        if (!$request->session()->has('users')) {
            $request->session()->put('users', [
                [
                    'id' => 1,
                    'name' => 'Amina Benali',
                    'email' => 'etudiant@univ.fr',
                    'password' => 'password',
                    'role' => 'etudiant',
                ],
                [
                    'id' => 2,
                    'name' => 'Karim Mansour',
                    'email' => 'accueil@univ.fr',
                    'password' => 'password',
                    'role' => 'accueil',
                ],
                [
                    'id' => 3,
                    'name' => 'Nadia Trabelsi',
                    'email' => 'responsable@univ.fr',
                    'password' => 'password',
                    'role' => 'responsable',
                ],
            ]);
        }

        if (!$request->session()->has('audit_logs')) {
            $request->session()->put('audit_logs', [
                [
                    'author' => 'Système',
                    'role' => 'Système',
                    'action' => 'Initialisation des données fictives de test',
                    'date' => date('Y-m-d'),
                    'time' => date('H:i:s'),
                ],
            ]);
        }
    }

    /**
     * Ajoute une entrée dans le journal des actions (auteur, date, heure).
     */
    public static function logAction(Request $request, string $action, ?array $user = null): void
    {
        self::initAuthSession($request);
        $actor = $user ?? $request->session()->get('auth_user');
        $logs = $request->session()->get('audit_logs', []);

        $logs[] = [
            'author' => $actor ? $actor['name'] : 'Visiteur anonyme',
            'role' => $actor ? (self::ROLES[$actor['role']] ?? $actor['role']) : 'Visiteur',
            'action' => $action,
            'date' => date('Y-m-d'),
            'time' => date('H:i:s'),
        ];

        $request->session()->put('audit_logs', $logs);
    }

    /**
     * Page d'accueil : présentation des services, accès connexion/inscription.
     */
    public function home(Request $request)
    {
        self::initAuthSession($request);

        return view('prototype.home', [
            'authUser' => $request->session()->get('auth_user'),
            'roles' => self::ROLES,
        ]);
    }

    public function showLogin(Request $request)
    {
        self::initAuthSession($request);

        return view('prototype.login', [
            'demoUsers' => $request->session()->get('users', []),
            'roles' => self::ROLES,
        ]);
    }

    public function login(Request $request)
    {
        self::initAuthSession($request);

        $email = trim((string) $request->input('email'));
        $password = (string) $request->input('password');
        $users = $request->session()->get('users', []);

        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $request->session()->put('auth_user', $user);
                self::logAction($request, "Connexion réussie ({$user['email']})", $user);

                return redirect()->route('home.index')->with('success', "Bienvenue, {$user['name']} !");
            }
        }

        return redirect()->route('login')->with('error', 'Identifiants invalides.');
    }

    public function showRegister(Request $request)
    {
        self::initAuthSession($request);

        return view('prototype.register', [
            'roles' => self::ROLES,
        ]);
    }

    public function register(Request $request)
    {
        self::initAuthSession($request);

        $name = trim((string) $request->input('name'));
        $email = trim((string) $request->input('email'));
        $password = (string) $request->input('password');
        $role = (string) $request->input('role', 'etudiant');

        if ($name === '' || $email === '' || $password === '' || !array_key_exists($role, self::ROLES)) {
            return redirect()->route('register')->with('error', 'Veuillez remplir tous les champs correctement.');
        }

        $users = $request->session()->get('users', []);
        foreach ($users as $u) {
            if ($u['email'] === $email) {
                return redirect()->route('register')->with('error', 'Cet email est déjà utilisé.');
            }
        }

        $newUser = [
            'id' => count($users) + 1,
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ];

        $users[] = $newUser;
        $request->session()->put('users', $users);
        $request->session()->put('auth_user', $newUser);

        self::logAction($request, "Inscription et connexion ({$email}, rôle : " . self::ROLES[$role] . ')', $newUser);

        return redirect()->route('home.index')->with('success', "Compte créé ! Bienvenue, {$name}.");
    }

    public function logout(Request $request)
    {
        $user = $request->session()->get('auth_user');
        if ($user) {
            self::logAction($request, "Déconnexion ({$user['email']})", $user);
        }
        $request->session()->forget('auth_user');

        return redirect()->route('home.index')->with('success', 'Vous êtes déconnecté.');
    }

    /**
     * Gestion des utilisateurs (réservé au Responsable).
     */
    public function usersIndex(Request $request)
    {
        self::initAuthSession($request);
        $authUser = $request->session()->get('auth_user');

        if (!$authUser || $authUser['role'] !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : réservé au Responsable.');
        }

        return view('prototype.admin.users', [
            'users' => $request->session()->get('users', []),
            'roles' => self::ROLES,
            'authUser' => $authUser,
        ]);
    }

    public function updateUserRole(Request $request, int $id)
    {
        self::initAuthSession($request);
        $authUser = $request->session()->get('auth_user');

        if (!$authUser || $authUser['role'] !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : réservé au Responsable.');
        }

        $newRole = (string) $request->input('role');
        if (!array_key_exists($newRole, self::ROLES)) {
            return redirect()->route('admin.users')->with('error', 'Rôle invalide.');
        }

        $users = $request->session()->get('users', []);
        foreach ($users as &$u) {
            if ($u['id'] === $id) {
                $oldRole = self::ROLES[$u['role']] ?? $u['role'];
                $u['role'] = $newRole;
                $request->session()->put('users', $users);

                if ($authUser['id'] === $id) {
                    $request->session()->put('auth_user', $u);
                }

                self::logAction($request, "Modification du rôle de {$u['name']} ({$oldRole} → " . self::ROLES[$newRole] . ')');

                return redirect()->route('admin.users')->with('success', "Rôle de {$u['name']} mis à jour.");
            }
        }
        unset($u);

        return redirect()->route('admin.users')->with('error', 'Utilisateur introuvable.');
    }

    /**
     * Journal des actions (consultable uniquement par le Responsable).
     */
    public function logsIndex(Request $request)
    {
        self::initAuthSession($request);
        $authUser = $request->session()->get('auth_user');

        if (!$authUser || $authUser['role'] !== 'responsable') {
            return redirect()->route('home.index')->with('error', 'Accès refusé : le journal des actions est réservé au Responsable.');
        }

        $logs = array_reverse($request->session()->get('audit_logs', []));

        return view('prototype.admin.logs', [
            'logs' => $logs,
            'authUser' => $authUser,
        ]);
    }
}

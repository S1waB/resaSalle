<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Amina Benali',
                'email' => 'etudiant@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'etudiant',
            ],
            [
                'name' => 'Karim Mansour',
                'email' => 'accueil@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'accueil',
            ],
            [
                'name' => 'Nadia Trabelsi',
                'email' => 'responsable@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'responsable',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }

        if (AuditLog::count() === 0) {
            AuditLog::create([
                'author' => 'Système',
                'role' => 'Système',
                'action' => 'Initialisation des utilisateurs et rôles en base de données',
                'action_date' => date('Y-m-d'),
                'action_time' => date('H:i:s'),
            ]);
        }
    }
}

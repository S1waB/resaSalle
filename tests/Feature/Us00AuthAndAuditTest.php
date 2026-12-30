<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Us00AuthAndAuditTest extends TestCase
{
    use RefreshDatabase;

    private function seedUsers(): array
    {
        return [
            'etudiant' => User::create([
                'name' => 'Amina Benali',
                'email' => 'etudiant@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'etudiant',
            ]),
            'accueil' => User::create([
                'name' => 'Karim Mansour',
                'email' => 'accueil@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'accueil',
            ]),
            'responsable' => User::create([
                'name' => 'Nadia Trabelsi',
                'email' => 'responsable@univ.fr',
                'password' => Hash::make('password'),
                'role' => 'responsable',
            ]),
        ];
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $this->seedUsers();

        $response = $this->post('/login', [
            'email' => 'etudiant@univ.fr',
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_invalid_credentials_show_clear_error_message(): void
    {
        $this->seedUsers();

        $response = $this->post('/login', [
            'email' => 'etudiant@univ.fr',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $this->followRedirects($response)->assertSee('Identifiants invalides.');
        $this->assertGuest();
    }

    public function test_only_responsable_can_access_admin_and_audit_logs(): void
    {
        $users = $this->seedUsers();

        // Étudiant bloqué
        $this->actingAs($users['etudiant'])->get('/admin/users')->assertRedirect('/');
        $this->actingAs($users['etudiant'])->get('/admin/logs')->assertRedirect('/');

        // Accueil bloqué
        $this->actingAs($users['accueil'])->get('/admin/users')->assertRedirect('/');
        $this->actingAs($users['accueil'])->get('/admin/logs')->assertRedirect('/');

        // Responsable autorisé
        $this->actingAs($users['responsable'])->get('/admin/users')->assertStatus(200);
        $this->actingAs($users['responsable'])->get('/admin/logs')->assertStatus(200);
    }

    public function test_user_can_logout(): void
    {
        $users = $this->seedUsers();

        $response = $this->actingAs($users['etudiant'])->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_actions_are_logged_with_author_date_and_time(): void
    {
        $users = $this->seedUsers();

        $this->post('/login', [
            'email' => 'etudiant@univ.fr',
            'password' => 'password',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'author' => 'Amina Benali',
            'role' => 'Étudiant',
        ]);

        $log = AuditLog::first();
        $this->assertNotNull($log->action_date);
        $this->assertNotNull($log->action_time);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class Sprint1Test extends TestCase
{
    public function test_us01_displays_12_free_rooms_with_name_and_capacity(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Salle 01');
        $response->assertSee('Salle 12');
        $response->assertSee('Capacité :');
        $response->assertSee('12 / 12');
    }

    public function test_us01_displays_message_when_no_room_is_free(): void
    {
        $this->post('/demo/no-rooms');

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Aucune salle libre pour ce créneau.');
    }

    public function test_us01_past_date_or_missing_slot_is_flagged(): void
    {
        // Règle à confirmer : une date passée ou un créneau manquant doit-il être signalé ?
        $responsePastDate = $this->get('/?date=2020-01-01&slot=09:00-10:00');
        $responsePastDate->assertStatus(200);
        $responsePastDate->assertSee('Date passée');

        $responseMissingSlot = $this->get('/?date=' . date('Y-m-d') . '&slot=');
        $responseMissingSlot->assertStatus(200);
        $responseMissingSlot->assertSee('Créneau manquant');
    }

    public function test_us02_displays_summary_before_validation(): void
    {
        $response = $this->get('/reserve?room_id=1&date=' . date('Y-m-d') . '&slot=09:00-10:00');

        $response->assertStatus(200);
        $response->assertSee('Récapitulatif de la réservation');
        $response->assertSee('Salle 01');
        $response->assertSee('Confirmer la réservation');
    }

    public function test_us02_validated_reservation_shows_confirmation(): void
    {
        $date = date('Y-m-d');
        $response = $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        $response->assertRedirect();
        $this->followRedirects($response)->assertSee('Réservation confirmée : Salle 01');
    }

    public function test_us02_prevents_double_booking_same_room_and_slot(): void
    {
        $date = date('Y-m-d');

        $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        // Deuxième tentative (retour arrière / double clic)
        $secondResponse = $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        $secondResponse->assertRedirect();
        $this->followRedirects($secondResponse)->assertSee('Double réservation impossible');
    }

    public function test_us03_cannot_confirm_before_slot_start(): void
    {
        $date = date('Y-m-d');
        $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        $this->post('/demo/time', ['phase' => 'before']);

        $reservations = session('reservations', []);
        $id = $reservations[0]['id'];

        $response = $this->post("/reservations/{$id}/confirm");
        $response->assertRedirect();
        $this->followRedirects($response)->assertSee('confirmation d\'arrivée n\'est possible que dès le début du créneau');
    }

    public function test_us03_confirm_within_15_minutes_sets_status_occupied(): void
    {
        $date = date('Y-m-d');
        $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        // Simulation temps Laravel (14 min 59 s après le début du créneau)
        $this->travelTo(now()->setTime(9, 14, 59));
        $this->post('/demo/time', ['phase' => 'within_15']);

        $reservations = session('reservations', []);
        $id = $reservations[0]['id'];

        $response = $this->post("/reservations/{$id}/confirm");
        $response->assertRedirect();
        $this->followRedirects($response)->assertSee('Occupée');
    }

    public function test_us03_after_15_minutes_without_confirmation_sets_status_expired(): void
    {
        $date = date('Y-m-d');
        $this->post('/reserve', [
            'room_id' => 1,
            'date' => $date,
            'slot' => '09:00-10:00',
        ]);

        $this->travelTo(now()->setTime(9, 15, 1));
        $this->post('/demo/time', ['phase' => 'after_15']);

        $response = $this->get('/reservations');
        $response->assertStatus(200);
        $response->assertSee('Expirée');
    }
}

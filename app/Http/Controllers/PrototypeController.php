<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrototypeController extends Controller
{
    /**
     * Créneaux horaires disponibles pour le prototype.
     */
    private array $slots = [
        '09:00-10:00',
        '10:00-11:00',
        '11:00-12:00',
        '14:00-15:00',
        '15:00-16:00',
        '16:00-17:00',
    ];

    /**
     * Initialise les données fictives en session (12 salles, réservations, état démo).
     */
    private function initSession(Request $request): void
    {
        if (!$request->session()->has('rooms')) {
            $rooms = [];
            $capacities = [4, 4, 6, 6, 6, 8, 8, 8, 10, 10, 12, 12];
            for ($i = 1; $i <= 12; $i++) {
                $rooms[] = [
                    'id' => $i,
                    'name' => sprintf('Salle %02d', $i),
                    'capacity' => $capacities[$i - 1],
                ];
            }
            $request->session()->put('rooms', $rooms);
        }

        if (!$request->session()->has('reservations')) {
            $request->session()->put('reservations', []);
        }

        if (!$request->session()->has('time_phase')) {
            $request->session()->put('time_phase', 'within_15');
        }
    }

    /**
     * US01 : Voir les salles libres selon la date et le créneau.
     */
    public function index(Request $request)
    {
        $this->initSession($request);

        $selectedDate = $request->query('date', date('Y-m-d'));
        $selectedSlot = $request->query('slot', $this->slots[0]);
        if (!in_array($selectedSlot, $this->slots, true)) {
            $selectedSlot = $this->slots[0];
        }

        $rooms = $request->session()->get('rooms', []);
        $reservations = $request->session()->get('reservations', []);
        $simulateNoRooms = (bool) $request->session()->get('simulate_no_rooms', false);

        if ($simulateNoRooms) {
            $freeRooms = [];
        } else {
            $occupiedRoomIds = [];
            foreach ($reservations as $res) {
                if (
                    $res['date'] === $selectedDate &&
                    $res['slot'] === $selectedSlot &&
                    in_array($res['status'], ['Réservée', 'Occupée'], true)
                ) {
                    $occupiedRoomIds[] = $res['room_id'];
                }
            }

            $freeRooms = array_values(array_filter($rooms, function ($room) use ($occupiedRoomIds) {
                return !in_array($room['id'], $occupiedRoomIds, true);
            }));
        }

        return view('prototype.rooms', [
            'freeRooms' => $freeRooms,
            'selectedDate' => $selectedDate,
            'selectedSlot' => $selectedSlot,
            'slots' => $this->slots,
            'simulateNoRooms' => $simulateNoRooms,
        ]);
    }

    /**
     * US02 : Afficher le récapitulatif avant validation de la réservation.
     */
    public function showReserve(Request $request)
    {
        $this->initSession($request);

        $roomId = (int) $request->query('room_id');
        $date = $request->query('date', date('Y-m-d'));
        $slot = $request->query('slot', $this->slots[0]);

        $rooms = $request->session()->get('rooms', []);
        $room = collect($rooms)->firstWhere('id', $roomId);

        if (!$room || !in_array($slot, $this->slots, true)) {
            return redirect()->route('rooms.index')->with('error', 'Salle ou créneau invalide.');
        }

        return view('prototype.reserve', [
            'room' => $room,
            'date' => $date,
            'slot' => $slot,
        ]);
    }

    /**
     * US02 : Enregistrer la réservation en session (anti-double réservation).
     */
    public function storeReservation(Request $request)
    {
        $this->initSession($request);

        $roomId = (int) $request->input('room_id');
        $date = (string) $request->input('date');
        $slot = (string) $request->input('slot');

        $rooms = $request->session()->get('rooms', []);
        $room = collect($rooms)->firstWhere('id', $roomId);

        if (!$room || !in_array($slot, $this->slots, true)) {
            return redirect()->route('rooms.index')->with('error', 'Salle ou créneau invalide.');
        }

        $reservations = $request->session()->get('reservations', []);

        // Vérification anti-double réservation
        foreach ($reservations as $res) {
            if (
                $res['room_id'] === $roomId &&
                $res['date'] === $date &&
                $res['slot'] === $slot &&
                in_array($res['status'], ['Réservée', 'Occupée'], true)
            ) {
                return redirect()
                    ->route('rooms.index', ['date' => $date, 'slot' => $slot])
                    ->with('error', 'Cette salle est déjà réservée sur ce créneau. Double réservation impossible.');
            }
        }

        $reservations[] = [
            'id' => uniqid('res_'),
            'room_id' => $room['id'],
            'room_name' => $room['name'],
            'capacity' => $room['capacity'],
            'date' => $date,
            'slot' => $slot,
            'status' => 'Réservée',
        ];

        $request->session()->put('reservations', $reservations);
        AuthController::logAction($request, "Réservation de {$room['name']} le {$date} ({$slot})");

        return redirect()
            ->route('rooms.index', ['date' => $date, 'slot' => $slot])
            ->with('success', "Réservation confirmée : {$room['name']} le {$date} ({$slot}).");
    }

    /**
     * US03 : Afficher mes réservations et gérer la confirmation d'arrivée.
     */
    public function reservations(Request $request)
    {
        $this->initSession($request);

        $timePhase = $request->session()->get('time_phase', 'within_15');
        $reservations = $request->session()->get('reservations', []);

        if ($timePhase === 'after_15') {
            $updated = false;
            foreach ($reservations as &$res) {
                if ($res['status'] === 'Réservée') {
                    $res['status'] = 'Expirée';
                    $updated = true;
                }
            }
            unset($res);
            if ($updated) {
                $request->session()->put('reservations', $reservations);
            }
        }

        return view('prototype.reservations', [
            'reservations' => array_reverse($reservations),
            'timePhase' => $timePhase,
        ]);
    }

    /**
     * US03 : Confirmer l'arrivée (statut "Occupée").
     */
    public function confirmArrival(Request $request, string $id)
    {
        $this->initSession($request);

        $timePhase = $request->session()->get('time_phase', 'within_15');
        if ($timePhase !== 'within_15') {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'La confirmation d\'arrivée n\'est possible que dès le début du créneau et pendant 15 minutes.');
        }

        $reservations = $request->session()->get('reservations', []);
        foreach ($reservations as &$res) {
            if ($res['id'] === $id && $res['status'] === 'Réservée') {
                $res['status'] = 'Occupée';
                $request->session()->put('reservations', $reservations);
                AuthController::logAction($request, "Confirmation d'arrivée pour {$res['room_name']} ({$res['date']} {$res['slot']})");

                return redirect()
                    ->route('reservations.index')
                    ->with('success', "Arrivée confirmée pour {$res['room_name']}. Statut : Occupée.");
            }
        }
        unset($res);

        return redirect()->route('reservations.index')->with('error', 'Réservation introuvable ou déjà traitée.');
    }

    /**
     * Bouton de démonstration : simuler le temps (avant, dans les 15 min, après 15 min).
     */
    public function setTimePhase(Request $request)
    {
        $phase = (string) $request->input('phase', 'within_15');
        if (in_array($phase, ['before', 'within_15', 'after_15'], true)) {
            $request->session()->put('time_phase', $phase);
        }

        return redirect()->route('reservations.index');
    }

    /**
     * Bouton de démonstration : simuler le cas "aucune salle libre".
     */
    public function toggleNoRooms(Request $request)
    {
        $current = (bool) $request->session()->get('simulate_no_rooms', false);
        $request->session()->put('simulate_no_rooms', !$current);

        return redirect()->back();
    }

    /**
     * Réinitialiser les données de démonstration en session.
     */
    public function resetDemo(Request $request)
    {
        $request->session()->forget(['rooms', 'reservations', 'simulate_no_rooms', 'time_phase']);
        $this->initSession($request);

        return redirect()->route('rooms.index')->with('success', 'Données de démonstration réinitialisées.');
    }
}

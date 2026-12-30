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

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoomBookingSeeder extends Seeder
{
    public function run()
    {
        // --- USERS ---
        $this->db->table('users')->insertBatch([
            ['username' => 'admin', 'password' => password_hash('admin123', PASSWORD_BCRYPT), 'role' => 'admin'],
            ['username' => 'user', 'password' => password_hash('user123', PASSWORD_BCRYPT), 'role' => 'user'],
            ['username' => 'user2', 'password' => password_hash('user123', PASSWORD_BCRYPT), 'role' => 'user'],
        ]);

        // --- ROOMS ---
        $this->db->table('rooms')->insertBatch([
            ['name' => 'Ruang Alpha', 'floor' => 1, 'capacity' => 8, 'tags' => 'TV,Papan Tulis', 'active' => 1],
            ['name' => 'Ruang Bravo', 'floor' => 2, 'capacity' => 12, 'tags' => 'Proyektor,AC', 'active' => 1],
            ['name' => 'Ruang Charlie', 'floor' => 3, 'capacity' => 20, 'tags' => 'Konferensi,Mic', 'active' => 1],
        ]);

        // --- BOOKINGS ---
        $this->db->table('bookings')->insertBatch([
            [
                'user_id' => 2,
                'room_id' => 1,
                'date' => date('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:30',
                'purpose' => 'Rapat Tim Akademik'
            ],
            [
                'user_id' => 3,
                'room_id' => 2,
                'date' => date('Y-m-d', strtotime('+1 day')),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'purpose' => 'Persiapan Acara Kampus'
            ],
        ]);
    }
}

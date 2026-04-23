<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(['email' => 'admin@hotel.com'], [
            'name'     => 'Hotel Admin',
            'phone'    => '01700000000',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Guest user
        User::firstOrCreate(['email' => 'guest@hotel.com'], [
            'name'     => 'Test Guest',
            'phone'    => '01800000000',
            'password' => Hash::make('password'),
            'role'     => 'guest',
        ]);

        // Sample rooms
        $rooms = [
            [
                'room_number'     => '101',
                'room_type'       => 'single',
                'price_per_night' => 50.00,
                'capacity'        => 1,
                'description'     => 'Cozy single room with city view.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC']),
            ],
            [
                'room_number'     => '102',
                'room_type'       => 'single',
                'price_per_night' => 55.00,
                'capacity'        => 1,
                'description'     => 'Comfortable single room with garden view.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Balcony']),
            ],
            [
                'room_number'     => '201',
                'room_type'       => 'double',
                'price_per_night' => 80.00,
                'capacity'        => 2,
                'description'     => 'Spacious double room perfect for couples.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar']),
            ],
            [
                'room_number'     => '202',
                'room_type'       => 'double',
                'price_per_night' => 90.00,
                'capacity'        => 2,
                'description'     => 'Premium double room with sea view.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar', 'Balcony']),
            ],
            [
                'room_number'     => '301',
                'room_type'       => 'deluxe',
                'price_per_night' => 120.00,
                'capacity'        => 3,
                'description'     => 'Luxury deluxe room with premium furnishings.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar', 'Jacuzzi']),
            ],
            [
                'room_number'     => '302',
                'room_type'       => 'deluxe',
                'price_per_night' => 130.00,
                'capacity'        => 3,
                'description'     => 'Deluxe family room with panoramic view.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar', 'Jacuzzi', 'Bathrobe']),
            ],
            [
                'room_number'     => '401',
                'room_type'       => 'suite',
                'price_per_night' => 200.00,
                'capacity'        => 4,
                'description'     => 'Presidential suite with butler service.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar', 'Jacuzzi', 'Butler Service', 'Private Pool']),
            ],
            [
                'room_number'     => '402',
                'room_type'       => 'suite',
                'price_per_night' => 250.00,
                'capacity'        => 4,
                'description'     => 'Royal honeymoon suite with ocean view.',
                'is_available'    => true,
                'amenities'       => json_encode(['WiFi', 'TV', 'AC', 'Mini-bar', 'Jacuzzi', 'Butler Service', 'Private Pool', 'Champagne']),
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['room_number' => $room['room_number']], $room);
        }
    }
}

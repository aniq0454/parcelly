<?php

namespace Database\Seeders;

use App\Models\Compartment;
use App\Models\LockerStation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create test users for each role
        User::updateOrCreate(
            ['email' => 'admin@parcelly.uitm.edu.my'],
            [
                'name' => 'Parcelly Admin',
                'phone_number' => '0123456789',
                'role' => 'admin',
                'student_staff_id' => 'STAFF-001',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mailroom@parcelly.uitm.edu.my'],
            [
                'name' => 'Mailroom Staff',
                'phone_number' => '0123456788',
                'role' => 'mailroom_staff',
                'student_staff_id' => 'STAFF-002',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'courier@parcelly.uitm.edu.my'],
            [
                'name' => 'Ahmad Courier (J&T)',
                'phone_number' => '0123456787',
                'role' => 'courier',
                'student_staff_id' => 'COUR-001',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@parcelly.uitm.edu.my'],
            [
                'name' => 'Ali bin Abu',
                'phone_number' => '0123456786',
                'role' => 'recipient',
                'student_staff_id' => '2024123456',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create sample UiTM locker stations and compartments
        $stations = [
            [
                'station_name' => 'Kolej Perindu Station A',
                'location_description' => 'Ground floor lobby near cafe, Kolej Perindu',
                'total_compartments' => 12,
                'status' => 'active',
            ],
            [
                'station_name' => 'FSKM Main Entrance',
                'location_description' => 'Beside security guardhouse, FSKM',
                'total_compartments' => 9,
                'status' => 'active',
            ],
        ];

        $sizes = ['small', 'medium', 'large'];

        foreach ($stations as $stationData) {
            $station = LockerStation::updateOrCreate(
                ['station_name' => $stationData['station_name']],
                $stationData
            );

            for ($i = 1; $i <= $station->total_compartments; $i++) {
                Compartment::updateOrCreate(
                    [
                        'station_id' => $station->id,
                        'compartment_number' => sprintf('C-%02d', $i),
                    ],
                    [
                        'size_category' => $sizes[($i - 1) % count($sizes)],
                        'availability_status' => 'vacant',
                    ]
                );
            }
        }
    }
}
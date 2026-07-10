<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin with GK credentials
        User::create([
            'name' => 'Admin GK',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create barbers
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Barbeiro $i",
                'email' => "barber$i@gk.com",
                'password' => Hash::make('123456'),
                'phone' => "11999999" . str_pad($i, 3, '0', STR_PAD_LEFT),
                'role' => 'barber',
                'bio' => "Barbeiro experiente com especialização em cortes modernos",
                'is_active' => true,
            ]);
        }

        // Create services
        $services = [
            ['name' => 'Corte Normal', 'price' => 40.00, 'duration_minutes' => 30],
            ['name' => 'Pigmentação Preta', 'price' => 50.00, 'duration_minutes' => 45],
            ['name' => 'Pigmentação Vermelha', 'price' => 60.00, 'duration_minutes' => 45],
            ['name' => 'Nevou (Platinado)', 'price' => 80.00, 'duration_minutes' => 60],
            ['name' => 'Barba', 'price' => 30.00, 'duration_minutes' => 20],
            ['name' => 'Sobrancelha', 'price' => 15.00, 'duration_minutes' => 15],
        ];

        foreach ($services as $service) {
            Service::create(array_merge($service, ['is_active' => true]));
        }

        // Create schedules for barbers
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $barbers = User::where('role', 'barber')->get();

        foreach ($barbers as $barber) {
            foreach ($daysOfWeek as $day) {
                Schedule::create([
                    'barber_id' => $barber->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '18:00:00',
                    'is_active' => true,
                ]);
            }
        }
    }
}
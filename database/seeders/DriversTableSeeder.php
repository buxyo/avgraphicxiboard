<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DriversTableSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [];

        for ($i = 0; $i < 50; $i++) {
            // Random name
            $first = fake()->firstName();
            $last = fake()->lastName();

            // Random phone: 514XXXXXXX
            $phone = '514' . rand(1000000, 9999999);

            // Random driver_id: one letter between U–Z + 4 random digits
            $driverId = chr(rand(85, 90)) . rand(1000, 9999);

            $drivers[] = [
                'full_name' => "{$first} {$last}",
                'phone_number' => $phone,
                'driver_id' => $driverId,
                'license_number' => null,
                'ssn' => null,
                'default_percentage' => 25.00,
                'default_rental_price' => 60.00,
                'added_by' => null,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('drivers')->insert($drivers);
    }
}

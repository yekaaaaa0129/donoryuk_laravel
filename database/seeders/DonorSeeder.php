<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donor;
use App\Models\Hospital;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        $hospital = Hospital::first();

        if (!$hospital) {
            return;
        }

        Donor::firstOrCreate(
            ['nik' => '1234567890123456'],
            [
                'fullname' => 'Budi Santoso',
                'blood_group' => 'A',
                'hospital_id' => $hospital->id,
                'preferred_time' => '09:00',
            ]
        );

        Donor::firstOrCreate(
            ['nik' => '2345678901234567'],
            [
                'fullname' => 'Siti Aminah',
                'blood_group' => 'B',
                'hospital_id' => $hospital->id,
                'preferred_time' => '10:30',
            ]
        );

        Donor::firstOrCreate(
            ['nik' => '3456789012345678'],
            [
                'fullname' => 'Andi Pratama',
                'blood_group' => 'O',
                'hospital_id' => $hospital->id,
                'preferred_time' => '13:00',
            ]
        );
    }
}

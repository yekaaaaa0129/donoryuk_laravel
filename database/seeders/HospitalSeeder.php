<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hospital;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        Hospital::firstOrCreate(
            ['name' => 'RSUP Dr. Sardjito'],
            [
                'address' => 'Jl. Kesehatan No.1, Yogyakarta',
                'phone' => '(0274) 587333',
                'hours' => '24 Jam',
                'latitude' => '-7.7686',
                'longitude' => '110.3721',
            ]
        );

        Hospital::firstOrCreate(
            ['name' => 'RS Bethesda'],
            [
                'address' => 'Jl. Jend. Sudirman No.70, Yogyakarta',
                'phone' => '(0274) 586688',
                'hours' => '24 Jam',
                'latitude' => '-7.7828',
                'longitude' => '110.3686',
            ]
        );

        Hospital::firstOrCreate(
            ['name' => 'RSUD Kota Yogyakarta'],
            [
                'address' => 'Jl. Ki Ageng Pemanahan No.1, Yogyakarta',
                'phone' => '(0274) 371195',
                'hours' => '24 Jam',
                'latitude' => '-7.8014',
                'longitude' => '110.3892',
            ]
        );
    }
}

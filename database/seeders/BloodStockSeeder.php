<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BloodStock;
use App\Models\Hospital;

class BloodStockSeeder extends Seeder
{
    public function run(): void
    {
        $hospital = Hospital::first();

        if (!$hospital) {
            return;
        }

        $stocks = [
            'A' => 10,
            'B' => 8,
            'AB' => 5,
            'O' => 12,
        ];

        foreach ($stocks as $group => $qty) {
            BloodStock::firstOrCreate(
                [
                    'hospital_id' => $hospital->id,
                    'blood_group' => $group,
                ],
                [
                    'quantity' => $qty,
                ]
            );
        }
    }
}

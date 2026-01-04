<?php

namespace App\Http\Controllers;

use App\Models\BloodStock;
use App\Models\Hospital;
use Illuminate\Http\Request;

class BloodStockController extends Controller
{
    /**
     * Simpan / update stok darah
     */
    public function store(Request $request)
    {
        $request->validate([
            'hospital_id' => 'required',
            'blood_group' => 'required|in:A,B,AB,O',
            'quantity' => 'required|integer|min:0',
        ]);

        BloodStock::updateOrCreate(
            [
                'hospital_id' => $request->hospital_id,
                'blood_group' => $request->blood_group,
            ],
            [
                'quantity' => $request->quantity,
            ]
        );

        return redirect()->back()
            ->with('success', 'Stok darah berhasil disimpan');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Donor; 
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Tampilkan dashboard admin + data rumah sakit
     */
    public function index()
    {
        $hospitals = Hospital::with('bloodStocks')->get();
        $donors = Donor::with('hospital')
                    ->where('status', 'pending')
                    ->get();

        return view('admin.dashboard', compact('hospitals', 'donors'));
    }

    /**
     * Simpan data rumah sakit baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
        ]);

        Hospital::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'hours' => $request->hours,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->back()
            ->with('success', 'Rumah sakit berhasil ditambahkan');
    }

    /**
     * Hapus rumah sakit
     */
    public function destroy(int $id)
    {
        Hospital::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Rumah sakit berhasil dihapus');
    }
}

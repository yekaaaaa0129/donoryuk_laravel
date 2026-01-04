<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    /**
     * Tampilkan form pendaftaran pendonor
     */
    public function showForm()
    {
        $hospitals = Hospital::all();
        return view('pages.daftar-pendonor', compact('hospitals'));
    }

    /**
     * Simpan data pendonor ke database
     */
    
    public function store(Request $request)
{
    $request->validate([
        'fullname'       => 'required|string|max:255',
        'nik'            => 'required|digits:16',
        'birthdate'      => 'required|date',
        'gender'         => 'required|in:L,P',
        'blood_group'    => 'required|in:A,B,AB,O',
        'rhesus' => 'required|in:Positive,Negative',
        'phone'          => 'required|string|max:20',
        'email'          => 'required|email',
        'address'        => 'required|string',
        'hospital_id'    => 'required|exists:hospitals,id',
        'preferred_time' => 'required',
    ]);

    Donor::create([
    'fullname' => $request->fullname,
    'nik' => $request->nik,
    'birthdate' => $request->birthdate,
    'gender' => $request->gender,
    'blood_group' => $request->blood_group,
    'rhesus' => $request->rhesus,
    'phone' => $request->phone,
    'email' => $request->email,
    'address' => $request->address,
    'last_donor_date' => $request->last_donor_date,
    'hospital_id' => $request->hospital_id,
    'preferred_time' => $request->preferred_time,
    'status' => 'pending', // 🔴 PENTING
    ]);


   return redirect('/konfirmasi-pendaftaran-pendonor');
}

}

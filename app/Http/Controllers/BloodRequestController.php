<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class BloodRequestController extends Controller
{
    /**
     * Tampilkan halaman ambil darah
     */
    public function show($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('pages.ambil-darah', compact('hospital'));
    }

    /**
     * Proses pengajuan pengambilan darah
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'hospital_id'    => 'required|exists:hospitals,id',
            'user_name'      => 'required|string|max:255',
            'user_address'   => 'required|string',
            'user_age'       => 'required|integer|min:0',
            'blood_group'    => 'required|in:A,B,AB,O',
            'quantity_taken' => 'required|integer|min:1',
        ]);

        /*
        |--------------------------------------------------------------------------
        | NOTE PENTING
        |--------------------------------------------------------------------------
        | Untuk sekarang kita belum simpan ke database (sesuai kondisi project kamu)
        | Nanti bisa dikembangkan ke tabel blood_requests
        */

        return redirect()
            ->back()
            ->with('success', 'Permintaan pengambilan darah berhasil dikirim.');
    }
}

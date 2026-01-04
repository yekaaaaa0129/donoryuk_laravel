<?php

namespace App\Http\Controllers;

use App\Models\Hospital;

class DonorPageController extends Controller
{
    public function index()
    {
        // Ambil rumah sakit + stok darah
        $hospitals = Hospital::with('bloodStocks')->get();

        return view('pages.donor', compact('hospitals'));
    }
}

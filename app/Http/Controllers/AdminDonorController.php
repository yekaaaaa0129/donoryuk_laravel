<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\BloodStock;
use Illuminate\Support\Facades\Auth;

class AdminDonorController extends Controller
{
    /**
     * Tampilkan daftar calon pendonor
     */
    public function index()
    {
        // 🔒 pastikan admin
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $donors = Donor::with('hospital')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.donor', compact('donors'));
    }

    /**
     * Approve pendonor + tambah stok darah
     */
    public function approve($id)
    {
        // 🔒 cek admin
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $donor = Donor::findOrFail($id);

        // ❌ kalau sudah approved, jangan dobel
        if ($donor->status === 'approved') {
            return redirect()->back()->with('error', 'Pendonor sudah disetujui');
        }

        // ✅ update status donor
        $donor->status = 'approved';
        $donor->save();

        // 🔥 TAMBAH STOK DARAH
        $stock = BloodStock::where('hospital_id', $donor->hospital_id)
            ->where('blood_group', $donor->blood_group)
            ->first();

        if ($stock) {
            $stock->quantity += 1;
            $stock->save();
        } else {
            BloodStock::create([
                'hospital_id' => $donor->hospital_id,
                'blood_group' => $donor->blood_group,
                'quantity'    => 1,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Pendonor disetujui & stok darah bertambah');
    }

    /**
     * Hapus data pendonor
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        Donor::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data pendonor dihapus');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Models\Perwakilan;
use Illuminate\Http\Request;

class ScanUndanganController extends Controller
{
    //
    public function scan($token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();
        $perwakilans = $perusahaan->perwakilans;
        return view('admin.undangan.form_scan', compact('perusahaan', 'perwakilans'));
    }
    public function checkIn(Request $request, $token)
    {
        $perwakilan = Perwakilan::findOrFail($request->perwakilan_id);

        $perwakilan->update([
            'hadir' => 1
        ]);

        return back()->with('success', 'Check-in berhasil');
    }
    public function reset($token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();

        $perusahaan->perwakilans()->update([
            'hadir' => 0
        ]);

        return response()->json(['success' => true]);
    }


    public function scan_now()
    {
        return view('admin.undangan.scan_now');
    }
}

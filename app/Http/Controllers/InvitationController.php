<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Perwakilan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{


    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Anda harus login.');
        }

        if ($user->role === 'admin') {
            // Admin lihat semua perusahaan
            $perusahaans = Perusahaan::with('perwakilans')->get();
            return view('admin.undangan.index', compact('perusahaans'));
        } elseif ($user->role === 'user') {
            // User lihat perusahaannya sendiri
            $perusahaan = $user->perusahaan; // pastikan relation user->perusahaan ada
            return view('user.dashboard', compact('perusahaan'));
        } else {
            abort(403, 'Role tidak dikenali');
        }
    }

    public function showForm($token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();
        return view('invite.form', compact('perusahaan'));
    }

    public function submitForm(Request $request, $token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();
        $request->validate([
            'nama.*' => 'required|string'
        ]);
        foreach ($request->nama as $nama) {
            Perwakilan::create([
                'perusahaan_id' => $perusahaan->id,
                'nama' => $nama
            ]);
        }
        return redirect()->back()->with('success', 'Perwakilan berhasil ditambahkan!');
    }

    public function scan($token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();
        $perwakilans = $perusahaan->perwakilans;
        return view('scan.form', compact('perusahaan', 'perwakilans'));
    }

    public function checkIn(Request $request, $token)
    {
        $perusahaan = Perusahaan::where('token', $token)->firstOrFail();
        $ids = $request->input('hadir', []);
        foreach ($ids as $id) {
            $p = Perwakilan::find($id);
            if ($p) {
                $p->hadir = true;
                $p->save();
            }
        }
        return redirect()->back()->with('success', 'Check-in berhasil!');
    }
}

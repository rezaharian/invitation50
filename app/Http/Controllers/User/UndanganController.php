<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Perwakilan;

class UndanganController extends Controller
{
    // form edit daftar perwakilan
    public function edit()
    {
        $perusahaan = Auth::user()->perusahaan;

        return view('user.undangan.edit', compact('perusahaan'));
    }

    // simpan perubahan (tambah / edit)
    public function update(Request $request)
    {

        // dd($request->toArray());
        $request->validate([
            'hadir' => 'required|boolean'
        ]);

        $perusahaan = Auth::user()->perusahaan;

        // update status hadir perusahaan
        $perusahaan->update([
            'hadir' => $request->hadir
        ]);

        // hapus perwakilan lama
        $perusahaan->perwakilans()->delete();

        // simpan perwakilan baru
        if ($request->perwakilan) {

            foreach ($request->perwakilan as $p) {

                if (!empty($p['nama'])) {

                    $perusahaan->perwakilans()->create([
                        'nama' => $p['nama'],
                        'bagian' => $p['bagian'] ?? null
                    ]);
                }
            }
        }

        return back()->with('success', 'Data berhasil diperbarui');
    }

    public function undnagan_saya(Perusahaan $undangan)
    {
        return view('user.undangan_saya', [
            'perusahaan' => $undangan
        ]);
    }
}

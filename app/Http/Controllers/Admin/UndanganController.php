<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UndanganController extends Controller
{
    // Tampilkan daftar perusahaan
    public function index()
    {
        $perusahaans = Perusahaan::with('perwakilans', 'user')->get();
        return view('admin.undangan.index', compact('perusahaans'));
    }

    // Form create
    public function create()
    {
        return view('admin.undangan.create_edit', [
            'perusahaan' => null
        ]);
    }

    // Simpan perusahaan + perwakilan
    public function store(Request $request)
    {
        $request->validate([
            'kode_perusahaan' => 'required|unique:perusahaans,kode_perusahaan',
            'nama_perusahaan' => 'required',
            'perwakilan.*.nama' => 'required',
        ]);

        // Buat user otomatis
        $user = User::create([
            'name' => $request->nama_perusahaan,
            'email' => Str::slug($request->kode_perusahaan) . '@extrupack.com',
            'password' => Hash::make($request->kode_perusahaan . 'ext50'),
            'role' => 'user',
        ]);

        // Buat perusahaan
        $perusahaan = Perusahaan::create([
            'user_id' => $user->id,
            'kode_perusahaan' => $request->kode_perusahaan,
            'nama_perusahaan' => $request->nama_perusahaan,
            'token' => Str::random(20),
        ]);

        // Simpan perwakilan
        if ($request->has('perwakilan')) {
            foreach ($request->perwakilan as $pw) {
                $perusahaan->perwakilans()->create([
                    'nama' => $pw['nama'],
                    'bagian' => $pw['bagian'] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.undangan.index')
            ->with('success', 'Perusahaan dan user berhasil dibuat!');
    }

    // Form edit
    public function edit(Perusahaan $undangan)
    {
        return view('admin.undangan.create_edit', [
            'perusahaan' => $undangan
        ]);
    }

    // Update perusahaan + perwakilan
    public function update(Request $request, Perusahaan $undangan)
    {
        $data = $request->validate([
            'kode_perusahaan' => 'required|string|unique:perusahaans,kode_perusahaan,' . $undangan->id,
            'nama_perusahaan' => 'required|string',
            'perwakilan.*.nama' => 'required|string',
            'perwakilan.*.bagian' => 'nullable|string',
        ]);

        // Update perusahaan
        $undangan->update([
            'kode_perusahaan' => $data['kode_perusahaan'],
            'nama_perusahaan' => $data['nama_perusahaan'],
        ]);

        // Hapus perwakilan lama dan buat baru
        $undangan->perwakilans()->delete();
        foreach ($data['perwakilan'] as $p) {
            $undangan->perwakilans()->create($p);
        }

        return redirect()->route('admin.undangan.index')
            ->with('success', 'Perusahaan dan perwakilan berhasil diupdate.');
    }

    // Hapus perusahaan + perwakilan
    // Hapus perusahaan + perwakilan + user
    public function destroy(Perusahaan $undangan)
    {
        // Hapus user terkait
        if ($undangan->user) {
            $undangan->user->delete();
        }

        // Hapus perusahaan (perwakilan otomatis ikut terhapus karena relasi onDelete('cascade'))
        $undangan->delete();

        return redirect()->route('admin.undangan.index')
            ->with('success', 'Perusahaan, perwakilan, dan user berhasil dihapus.');
    }
}

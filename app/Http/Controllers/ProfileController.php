<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Karyawans;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cocokkan berdasarkan EMAIL
        $karyawans = Karyawans::where('email', $user->email)->first();

        if (!$karyawans) {
            abort(403, 'Data karyawan tidak ditemukan');
        }

        return view('profile.profile', compact('karyawans'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $karyawans = Karyawans::where('email', $user->email)->firstOrFail();

        $validated = $request->validate([
            'nama' => 'required',
            'NIP' => 'required|unique:karyawans,NIP,' . $karyawans->id_karyawan . ',id_karyawan',

            'jabatan' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'image_path' => 'nullable|image|max:2048',
        ]);

        // UPDATE DATA (BUKAN CREATE)
        $karyawans->update($validated);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('karyawans', 'public');
            $karyawans->update(['image_path' => $path]);
        }

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}

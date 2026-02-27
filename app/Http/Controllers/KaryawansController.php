<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawans;
use Illuminate\Support\Facades\Storage;

class KaryawansController extends Controller
{
    /**
     * Display all karyawan data.
     */
    public function index()
    {
        $karyawans = Karyawans::all();
        return view('karyawans.index', compact('karyawans'));
    }

    /**
     * Show the form for creating a new karyawan.
     */
    public function create()
    {
        return view('karyawans.form');
    }

    /**
     * Store a newly created karyawan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'NIP' => 'required',
            'jabatan' => 'required',
            'tempat_tanggal_lahir' => 'required',
            'status' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'email' => 'required|email',
            'tanggal_masuk' => 'required|date',
            'image_path' => 'nullable|image|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('karyawan_images', 'public');
        }

        Karyawans::create($validated);

        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified karyawan.
     */
    public function edit($id)
{
    $karyawans = Karyawans::findOrFail($id);
    return view('karyawans.form', compact('karyawans'));
}


    /**
     * Update the specified karyawan.
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawans::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'NIP' => 'required',
            'jabatan' => 'required',
            'tempat_tanggal_lahir' => 'required',
            'status' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'email' => 'required|email',
            'tanggal_masuk' => 'required|date',
            'image_path' => 'nullable|image|max:2048',
        ]);

        // Update image only if new file uploaded
        if ($request->hasFile('image_path')) {
            // Delete old image if exists
            if ($karyawan->image_path && Storage::disk('public')->exists($karyawan->image_path)) {
                Storage::disk('public')->delete($karyawan->image_path);
            }

            $validated['image_path'] = $request->file('image_path')->store('karyawan_images', 'public');
        }

        $karyawan->update($validated);

        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified karyawan.
     */
    public function destroy($id)
    {
        $karyawan = Karyawans::findOrFail($id);

        // Hapus gambar jika ada
        if ($karyawan->image_path && Storage::disk('public')->exists($karyawan->image_path)) {
            Storage::disk('public')->delete($karyawan->image_path);
        }

        $karyawan->delete();

        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}

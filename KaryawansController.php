<?php

namespace App\Http\Controllers;

use App\Models\karyawans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawansController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $karyawans = karyawans::all();
        return view('karyawans.index', compact('karyawans'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user()->hasrole('admin')){
            abort(404);
        }
        return view('karyawans.form', ['karyawans' => new karyawans()]);
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'jabatan' => 'required|string|max:30',
            'tempat_tanggal_lahir' => 'required|string|max:50',
            'status' => 'required|string|max:20',
            'jenis_kelamin' => 'required|string|max:10',
            'agama' => 'required|string|max:15',
            'alamat' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:15',
            'email' => 'required|email|max:50',
            'tanggal_masuk' => 'required|date',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('images', 'public');
        }

        $karyawans = new Karyawans();
        
        $karyawans->nama = $request->nama;
        $karyawans->nip = 'NIP-' . date('Ymd') . rand(100, 999);     
        $karyawans->jabatan = $request->jabatan;
        $karyawans->tempat_tanggal_lahir = $request->tempat_tanggal_lahir;
        $karyawans->status = $request->status;
        $karyawans->jenis_kelamin = $request->jenis_kelamin;
        $karyawans->agama = $request->agama;
        $karyawans->alamat = $request->alamat;
        $karyawans->nomor_telepon = $request->nomor_telepon;
        $karyawans->email = $request->email;
        $karyawans->tanggal_masuk = $request->tanggal_masuk;
        $karyawans->image_path = $path;
       
       

        $karyawans->save();
        return redirect()->route('karyawans.index')->with('success', 'Data jadwal berhasil disimpan.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(karyawans $karyawans)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(karyawans $karyawans)
    {
        return view('karyawans.form', compact('karyawans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, karyawans $karyawans)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'nip' => 'required|string|max:20',
            'jabatan' => 'required|string|max:30',
            'tempat_tanggal_lahir' => 'required|string|max:50',
            'status' => 'required|string|max:20',
            'jenis_kelamin' => 'required|string|max:10',
            'agama' => 'required|string|max:15',
            'alamat' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:15',
            'email' => 'required|email|max:50',
            'tanggal_masuk' => 'required|date',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $karyawans->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'tempat_tanggal_lahir' => $request->tempat_tanggal_lahir,
            'status' => $request->status,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);
        if ($request->hasFile('image_path')) {



            if ($karyawans->image_path && Storage::disk('public')->exists($karyawans->image_path)) {

                Storage::disk('public')->delete($karyawans->image_path);

            }

            // Simpan foto baru

            $path = $request->file('image_path')->store('karyawans', 'public');

            $karyawans->image_path = $path;

        }

        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(karyawans $karyawans)
{
    if ($karyawans->image_path && Storage::disk('public')->exists($karyawans->image_path)) {
            Storage::disk('public')->delete($karyawans->image_path);
        }
    $karyawans->delete();
    return redirect()->route('karyawans.index')->with('success', 'Data berhasil dihapus.');
}

}

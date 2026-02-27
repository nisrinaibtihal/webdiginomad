<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penilaians;
use App\Models\Karyawans;
use Illuminate\Support\Facades\Auth;

class PenilaiansController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $penilaians = Penilaians::with('karyawans')->get();
    return view('penilaians.index', compact('penilaians'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user()->hasRole('admin')){
            abort(403);
        }

        $karyawans = Karyawans::all(); 
        return view('penilaians.form', [
            'karyawans' => $karyawans,
            'penilaians' => null
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'kategori' => 'required|string|max:255',
            'skor' => 'required|integer|min:1|max:5',
            'tahun_ajaran' => 'required|string',
            'catatan_positif' => 'nullable|string',
            'catatan_perbaikan' => 'nullable|string',
        ]);

        Penilaians::create([
            'id_karyawan' => $validated['id_karyawan'],
            'kategori' => $validated['kategori'],
            'skor' => $validated['skor'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'catatan_positif' => $validated['catatan_positif'],
            'catatan_perbaikan' => $validated['catatan_perbaikan'],
            'id_penilai' => Auth::user()->id,
        ]);

        return redirect()->route('penilaians.index')->with('success', 'Data penilaian berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penilaians $penilaians)
    {
        $karyawans = Karyawans::all();
        return view('penilaians.form', compact('penilaians', 'karyawans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penilaians $penilaians)
    {
        $validated = $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'kategori' => 'required|string|max:255',
            'skor' => 'required|integer|min:1|max:5',
            'tahun_ajaran' => 'required|string',
            'catatan_positif' => 'nullable|string',
            'catatan_perbaikan' => 'nullable|string',
        ]);

        $penilaians->update($validated);

        return redirect()->route('penilaians.index')->with('success', 'Data penilaian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penilaians $penilaians)
    {
        $penilaians->delete();
        return redirect()->route('penilaians.index')->with('success', 'Data penilaian berhasil dihapus.');
    }
}

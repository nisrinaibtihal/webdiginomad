<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensis;
use App\Models\karyawans;
use Illuminate\Support\Facades\Auth;

class AbsensisController extends Controller
{
    public function index()
    {
        $absensis = Absensis::all();
        return view('absensis.index', compact('absensis'));
    }

    public function create()
    {
        $karyawans = karyawans::all();
        return view('absensis.form', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|integer',
            'tanggal' => 'required',
            'status_karyawan' => 'required',
            'waktu_masuk' => $request->status_karyawan == 'Hadir' ? 'required' : 'nullable',
            'waktu_keluar'=> $request->status_karyawan == 'Hadir' ? 'required' : 'nullable',
        ]);

        $absensis = new Absensis();
        $absensis->id_karyawan = $request->id_karyawan;
        $absensis->tanggal = $request->tanggal;
        $absensis->status_karyawan = $request->status_karyawan;
        $absensis->waktu_masuk = $request->waktu_masuk;
        $absensis->waktu_keluar = $request->waktu_keluar;
        $absensis->save();

        return redirect()->route('absensis.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $absensis = Absensis::findOrFail($id);
        $karyawans = Karyawans::all(); // WAJIB ADA

        return view('absensis.form', compact('absensis', 'karyawans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_karyawan' => 'required|integer',
            'tanggal' => 'required',
            'status_karyawan' => 'required',
            'waktu_masuk' => $request->status_karyawan == 'Hadir' ? 'required' : 'nullable',
            'waktu_keluar'=> $request->status_karyawan == 'Hadir' ? 'required' : 'nullable',
        ]);

        $absensis = Absensis::findOrFail($id);
        $absensis->id_karyawan = $request->id_karyawan;
        $absensis->tanggal = $request->tanggal;
        $absensis->status_karyawan = $request->status_karyawan;
        $absensis->waktu_masuk = $request->waktu_masuk;
        $absensis->waktu_keluar = $request->waktu_keluar;
        $absensis->save();

        return redirect()->route('absensis.index')->with('success', 'Data berhasil diubah.');
    }

    public function destroy($id)
    {
        $absensis = Absensis::findOrFail($id);
        $absensis->delete();

        return redirect()->route('absensis.index')->with('success', 'Data berhasil dihapus.');
    }
    public function show($id)
{
    $absensi = Absensis::findOrFail($id);
    return view('absensis.show', compact('absensi'));
}

  

}

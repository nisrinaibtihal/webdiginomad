<?php

namespace App\Http\Controllers;

use App\Models\Jadwals;
use App\Models\Karyawans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalsController extends Controller
{
    public function index()
    {
        $jadwals = Jadwals::with('karyawans')->get();
        return view('jadwals.index', compact('jadwals'));
    }

    public function create()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(404);
        }

        $karyawans = Karyawans::all();

        return view('jadwals.form', [
            'jadwals' => null,
            'karyawans' => $karyawans
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keterangan' => 'nullable',
        ]);

        Jadwals::create($request->all());

        return redirect()->route('jadwals.index')
            ->with('success', 'Data jadwal berhasil disimpan.');
    }

    public function edit(Jadwals $jadwal)
    {
        $karyawans = Karyawans::all();
        return view('jadwals.form', [
            'jadwals' => $jadwal,
            'karyawans' => $karyawans
        ]);
    }

    public function update(Request $request, Jadwals $jadwal)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keterangan' => 'required',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwals.index')
            ->with('success', 'Data jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwals $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwals.index')
            ->with('success', 'Data jadwal berhasil dihapus.');
    }
}

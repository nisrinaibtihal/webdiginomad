<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gajih;
use App\Models\karyawans;

use Illuminate\Support\Facades\Auth;

class GajihController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
     $user = Auth::user();

    if ($user->hasRole('admin')) {
        $gajih = Gajih::with('karyawans')->get();
    } else {
        $gajih = Gajih::whereHas('karyawans', function ($query) use ($user) {
            $query->where('email', $user->email);
        })->with('karyawans')->get();
    }

    return view('gajih.index', compact('gajih'));

}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $karyawans = karyawans::all(); 
        if (!Auth::user()->hasRole('admin')) {
            abort(404);
        }

        return view('gajih.form', [
        'karyawans' => $karyawans,
        'gajih' => null
    ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
    'id_karyawan' => 'required|exists:karyawans,id_karyawan',
    'bulan' => 'required|string',
    'tahun' => 'required|integer',
    'gaji_pokok' => 'required|numeric',
    'tunjangan' => 'required|numeric',
    'potongan' => 'required|numeric',
    'total_gaji' => 'required|numeric',
]);
       $gajih = new Gajih();
        $gajih->id_karyawan = $request->id_karyawan;  // 🔥 PENTING
        $gajih->bulan = $request->bulan;
        $gajih->tahun = $request->tahun;
        $gajih->gaji_pokok = $request->gaji_pokok;
        $gajih->tunjangan = $request->tunjangan;
        $gajih->potongan = $request->potongan;
        $gajih->total_gaji = $request->total_gaji;
        $gajih->save();


        // ✔ perbaikan: withSuccess() hanya boleh 1 parameter
        return redirect()
            ->route('gajih.index')
            ->with('success', 'Data gaji berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit(Gajih $gajih)
    {
        abort_if(!Auth::user()->hasRole('admin'), 403);

        $karyawans = karyawans::all();
        return view('gajih.form', compact('gajih', 'karyawans'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gajih $gajih)
    {
    
        $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id_karyawan',
            'bulan' => 'required|string',
            'tahun' => 'required|string',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'required|numeric',
            'potongan' => 'required|numeric',
            'total_gaji' => 'required|numeric',
        ]);
        $gajih->id_karyawan = $request->id_karyawan;  // 🔥 PENTING
        $gajih->bulan = $request->bulan;
        $gajih->tahun = $request->tahun;
        $gajih->gaji_pokok = $request->gaji_pokok;
        $gajih->tunjangan = $request->tunjangan;
        $gajih->potongan = $request->potongan;
        $gajih->total_gaji = $request->total_gaji;
        $gajih->save();

        return redirect()
            ->route('gajih.index')
            ->with('success', 'Data gaji berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gajih $gajih)
    {
        $gajih->delete();

        return redirect()
            ->route('gajih.index')
            ->with('success', 'Data gaji berhasil dihapus.');
    }
}

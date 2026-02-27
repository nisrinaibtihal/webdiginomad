<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawans; 

class PhotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $karyawans = \App\Models\karyawans::all(); // ambil semua data dari tabel
        return view('karyawans.index', compact('karyawans'));

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('karyawans.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $karyawans = new Karyawans();
        $karyawans->nama = $request->nama;
        $karyawans->nip = $request->nip;
        $karyawans->jabatan = $request->jabatan;
        $karyawans->tempat_tanggal_lahir = $request->tempat_tanggal_lahir;
        $karyawans->status = $request->status;
        $karyawans->jenis_kelamin = $request->jenis_kelamin;
        $karyawans->agama = $request->agama;
        $karyawans->alamat = $request->alamat;
        $karyawans->nomor_telepon = $request->nomor_telepon;
        $karyawans->email = $request->email;
        $karyawans->tanggal_masuk = $request->tanggal_masuk;
       
       
       

        $karyawans->save();
        return redirect()->back()->withSuccess('success', 'Data Karyawan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         return 'Hello World show';
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         return 'Hello World edit';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         return 'Hello World update';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         return 'Hello World destory';
    }
}

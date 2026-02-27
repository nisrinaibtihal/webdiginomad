@extends('layout.layout')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-9">

        <div class="card shadow-sm">
            <div class="card-body">

                <h3 class="mb-4 fw-bold">Profil Saya</h3>

                <div class="row">

                    {{-- ================= ADMIN PROFILE ================= --}}
                    @role('admin')
                    <div class="col-md-12 text-center">

                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&size=150"
                             class="rounded-circle img-thumbnail mb-3">

                        <h5 class="fw-bold">{{ auth()->user()->name }}</h5>
                        <p class="text-muted">Administrator</p>

                        <div class="alert alert-info mt-3">
                            Akun administrator tidak memiliki data karyawan.
                        </div>

                    </div>
                    @endrole


                    {{-- ================= USER / KARYAWAN PROFILE ================= --}}
                    @role('user')
                    <div class="col-md-4 text-center border-end">

                        <div class="mb-3">
                            @if ($karyawans->image_path)
                                <img src="{{ asset('storage/'.$karyawans->image_path) }}"
                                     class="rounded-circle img-thumbnail"
                                     width="150" height="150"
                                     style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $karyawans->nama }}&size=150"
                                     class="rounded-circle img-thumbnail">
                            @endif
                        </div>

                        <h5 class="fw-bold">{{ $karyawans->nama }}</h5>
                        <p class="text-muted">{{ $karyawans->jabatan }}</p>

                    </div>

                    {{-- ================= FORM UPDATE ================= --}}
                    <div class="col-md-8">

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama"
                                       value="{{ old('nama', $karyawans->nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="NIP"
                                       value="{{ old('NIP', $karyawans->NIP) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <input type="text" class="form-control" name="jabatan"
                                       value="{{ old('jabatan', $karyawans->jabatan) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input type="text" class="form-control" name="alamat"
                                       value="{{ old('alamat', $karyawans->alamat) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="nomor_telepon"
                                       value="{{ old('nomor_telepon', $karyawans->nomor_telepon) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Baru</label>
                                <input type="file" class="form-control" name="image_path">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Update Profil
                            </button>

                        </form>

                    </div>
                    @endrole

                </div>

            </div>
        </div>

    </div>
</div>

@endsection

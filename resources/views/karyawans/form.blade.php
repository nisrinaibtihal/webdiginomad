<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

@extends("layout.layout")
@section('content')

<div class="row">
    <div class="col-xxl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">
                    {{ isset($karyawans) && $karyawans->exists ? 'Edit Karyawan' : 'Tambah Karyawan' }}
                </h4>
            </div>

            <div class="card-body">

                {{-- Tampilkan Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <strong>Periksa kembali input Anda:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form 
                    action="{{ isset($karyawans->id_karyawan) 
                        ? route('karyawans.update', $karyawans->id_karyawan) 
                        : route('karyawans.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @if (isset($karyawans->id_karyawan))
                        @method('PUT')
                    @endif


                    <div class="row g-3">

                        {{-- NAMA --}}
                        <div class="col-md-12">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama"
                                value="{{ old('nama', $karyawans->nama ?? '') }}">
                        </div>

                        {{-- NIP --}}
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="number" class="form-control" name="NIP"
                                value="{{ old('NIP', $karyawans->NIP ?? '') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="jabatan">
                                <option value="">-- Pilih Jabatan --</option>

                        <option value="Direktur"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'Direktur' ? 'selected' : '' }}>
                            Direktur
                        </option>

                        <option value="Manajer"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'Manajer' ? 'selected' : '' }}>
                            Manajer
                        </option>

                        <option value="HRD"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'HRD' ? 'selected' : '' }}>
                            HRD
                        </option>

                        <option value="Social Media Specialist"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'Social Media Specialist' ? 'selected' : '' }}>
                            Social Media Specialist
                        </option>

                        <option value="Team Creative"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'Team Creative' ? 'selected' : '' }}>
                            Team Creative
                        </option>

                        <option value="Magang"
                            {{ old('jabatan', $karyawans->jabatan ?? '') == 'Magang' ? 'selected' : '' }}>
                            Magang
                        </option>

                        </select>
                    </div>


                        {{-- Email --}}
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                value="{{ old('email', $karyawans->email ?? '') }}">
                        </div>

                        {{-- Tempat & Tgl Lahir --}}
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tempat_tanggal_lahir"
                                value="{{ old('tempat_tanggal_lahir', $karyawans->tempat_tanggal_lahir ?? '') }}">
                        </div>

                       {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="Tetap"
                                    {{ old('status', $karyawans->status ?? '') == 'Tetap' ? 'selected' : '' }}>
                                    Tetap
                                </option>
                                <option value="Kontrak"
                                    {{ old('status', $karyawans->status ?? '') == 'Kontrak' ? 'selected' : '' }}>
                                    Kontrak
                                </option>
                                <option value="Honorer"
                                    {{ old('status', $karyawans->status ?? '') == 'Honorer' ? 'selected' : '' }}>
                                    Honorer
                                </option>
                            </select>
                        </div>


                       {{-- Jenis Kelamin --}}
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki" 
                                    {{ old('jenis_kelamin', $karyawans->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan" 
                                    {{ old('jenis_kelamin', $karyawans->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>


                        {{-- Agama --}}
                        <div class="col-md-6">
                            <label class="form-label">Agama</label>
                            <input type="text" class="form-control" name="agama"
                                value="{{ old('agama', $karyawans->agama ?? '') }}">
                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <input type="text" class="form-control" name="alamat"
                                value="{{ old('alamat', $karyawans->alamat ?? '') }}">
                        </div>

                        {{-- Nomor Telepon --}}
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="number" class="form-control" name="nomor_telepon"
                                value="{{ old('nomor_telepon', $karyawans->nomor_telepon ?? '') }}">
                        </div>

                        {{-- Tanggal Masuk --}}
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" class="form-control" name="tanggal_masuk"
                                value="{{ old('tanggal_masuk', $karyawans->tanggal_masuk ?? '') }}">
                        </div>

                        {{-- Foto --}}
                        <div class="col-md-12">
                            <label class="form-label">Foto Karyawan</label>
                            <input type="file" class="form-control" name="image_path">

                            @if(isset($karyawans->image_path))
                                <img src="{{ asset('storage/' . $karyawans->image_path) }}" 
                                     alt="Foto Karyawan" class="img-thumbnail mt-2" width="150">
                            @endif
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        {{ isset($karyawans->id_karyawan) ? 'Update' : 'Simpan' }}
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- SweetAlert Success --}}
@if (session()->has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK'
    });
</script>
@endif

{{-- SweetAlert Error --}}
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: 'Periksa kembali input Anda.',
        confirmButtonText: 'Mengerti'
    });
</script>
@endif

@endsection

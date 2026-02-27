@extends("layout.layout")

@section('content')

{{-- JQuery & SweetAlert --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.all.min.js"></script>

<div class="row">
    <div class="col-xxl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">
                    {{ isset($jadwals) ? 'Edit Jadwal' : 'Tambah Jadwal' }}
                </h4>
            </div>

            <div class="card-body">

                {{-- Error Validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form 
                    action="{{ isset($jadwals) 
                        ? route('jadwals.update', $jadwals->id) 
                        : route('jadwals.store') }}" 
                    method="POST"
                >
                    @csrf

                    @if (isset($jadwals))
                        @method('PUT')
                    @endif

                    {{-- PILIH KARYAWAN --}}
                    <div class="mb-3">
                        <label class="form-label">Karyawan</label>
                        <select name="id_karyawan" class="form-control" required>
                            <option value="">-- Nama Karyawan --</option>
                            @foreach($karyawans as $k)
                                <option value="{{ $k->id_karyawan }}"
                                    {{ old('id_karyawan', $jadwals->id_karyawan ?? '') == $k->id_karyawan ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- HARI --}}
                    <div class="mb-3">
                        <label class="form-label">Hari</label>
                        <input type="text" name="hari" class="form-control"
                            value="{{ old('hari', $jadwals->hari ?? '') }}" required>
                    </div>

                    {{-- JAM MULAI --}}
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control"
                            value="{{ old('jam_mulai', $jadwals->jam_mulai ?? '') }}" required>
                    </div>

                    {{-- JAM SELESAI --}}
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control"
                            value="{{ old('jam_selesai', $jadwals->jam_selesai ?? '') }}" required>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan', $jadwals->keterangan ?? '') }}</textarea>
                    </div>

                    {{-- BUTTON --}}
                    <button type="submit" class="btn btn-primary">
                        {{ isset($jadwals) ? 'Update' : 'Simpan' }}
                    </button>

                    <a href="{{ route('jadwals.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- SweetAlert SUCCESS --}}
@if (session()->has('success'))
<script>
    $(document).ready(function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

{{-- SweetAlert ERROR --}}
@if ($errors->any())
<script>
    $(document).ready(function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Periksa kembali inputan anda',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@endsection

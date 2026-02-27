@extends('layout.layout')

@section('content')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<div class="row">
    <div class="col-xxl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">
                    {{ isset($gajih) && $gajih->exists ? 'Edit Gaji' : 'Tambah Gaji' }}
                </h4>
            </div>

            <div class="card-body">

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                @if(isset($gajih) && $gajih->exists)
                    <form method="POST" action="{{ route('gajih.update', $gajih->id) }}">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('gajih.store') }}">
                @endif

                    @csrf

                    {{-- PILIH KARYAWAN --}}
                    <div class="mb-3">
                        <label class="form-label">Karyawan</label>
                        <select name="id_karyawan" class="form-control">
                            <option value="">-- Nama Karyawan --</option>
                            @foreach($karyawans as $k)
                                <option value="{{ $k->id_karyawan }}"
                                    {{ old('id_karyawan', $gajih->id_karyawan ?? '') == $k->id_karyawan ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- BULAN --}}
                    <div class="mb-3">
                        <label for="bulan" class="form-label">Bulan</label>
                        <input type="text" name="bulan" id="bulan" class="form-control"
                               value="{{ old('bulan', $gajih->bulan ?? '') }}">
                    </div>

                    {{-- TAHUN --}}
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <input type="number" name="tahun" id="tahun" class="form-control"
                               value="{{ old('tahun', $gajih->tahun ?? '') }}">
                    </div>

                    {{-- GAJI POKOK --}}
                    <div class="mb-3">
                        <label for="gaji_pokok" class="form-label">Gaji Pokok</label>
                        <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control"
                               value="{{ old('gaji_pokok', $gajih->gaji_pokok ?? '') }}">
                    </div>

                    {{-- TUNJANGAN --}}
                    <div class="mb-3">
                        <label for="tunjangan" class="form-label">Tunjangan</label>
                        <input type="number" name="tunjangan" id="tunjangan" class="form-control"
                               value="{{ old('tunjangan', $gajih->tunjangan ?? '') }}">
                    </div>

                    {{-- POTONGAN --}}
                    <div class="mb-3">
                        <label for="potongan" class="form-label">Potongan</label>
                        <input type="number" name="potongan" id="potongan" class="form-control"
                               value="{{ old('potongan', $gajih->potongan ?? '') }}">
                    </div>

                    {{-- TOTAL GAJI --}}
                    <div class="mb-3">
                        <label for="total_gaji" class="form-label">Total Gaji</label>
                        <input type="number" name="total_gaji" id="total_gaji" class="form-control" readonly
                               value="{{ old('total_gaji', $gajih->total_gaji ?? '') }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert Success --}}
@if (session('success'))
<script>
    $(function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

{{-- SweetAlert Error --}}
@if ($errors->any())
<script>
    $(function() {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Periksa kembali input Anda.',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

{{-- Script Hitung Total --}}
<script>
    $(function() {
        function hitungTotal() {
            let gaji = parseFloat($('#gaji_pokok').val()) || 0;
            let tunj = parseFloat($('#tunjangan').val()) || 0;
            let pot = parseFloat($('#potongan').val()) || 0;

            let total = gaji + tunj - pot;
            $('#total_gaji').val(total);
        }

        $('#gaji_pokok, #tunjangan, #potongan').on('input', hitungTotal);
        hitungTotal();
    });
</script>

@endsection

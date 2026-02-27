@extends('layout.layout')

@section('content')


<div class="card">
    <div class="card-header">
        <h4 class="mb-0">
            {{ isset($absensis) ? 'Edit Absensi' : 'Tambah Absensi' }}
        </h4>
    </div>

    <div class="card-body">

        {{-- SweetAlert Error --}}
        @if ($errors->any())
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: 'Periksa kembali input Anda.',
                });
            </script>

            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Form --}}
        @if(isset($absensis))
            <form method="POST" action="{{ route('absensis.update', $absensis->id) }}">
                @method('PUT')
        @else
            <form method="POST" action="{{ route('absensis.store') }}">
        @endif

            @csrf

            {{-- Karyawan --}}
            <div class="mb-3">
                <label class="form-label">Karyawan</label>
                <select name="id_karyawan" class="form-control">
                    <option value="">-- Nama Karyawan --</option>
                    @foreach($karyawans as $k)
                        <option value="{{ $k->id_karyawan }}"
                            {{ old('id_karyawan', $absensis->id_karyawan ?? '') == $k->id_karyawan ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal --}}
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                    value="{{ old('tanggal', $absensis->tanggal ?? '') }}">
            </div>


       {{-- Status --}}
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status_karyawan" id="status_karyawan" class="form-control">
        <option value="">-- Pilih Status --</option>
        @foreach(['Hadir','Izin','Sakit','Cuti'] as $s)
            <option value="{{ $s }}"
                {{ old('status_karyawan', $absensis->status_karyawan ?? '') == $s ? 'selected' : '' }}>
                {{ $s }}
            </option>

        @endforeach
    </select>
</div>

{{-- Clock In --}}
<div class="mb-3">
    <label class="form-label">Clock In</label>
    <div class="input-group">
        <input type="time" id="waktu_masuk" name="waktu_masuk" class="form-control"
               value="{{ old('waktu_masuk', $absensis->waktu_masuk ?? '') }}">
        <button type="button" class="btn btn-success" id="btn_clock_in">Clock In</button>
    </div>
</div>

{{-- Clock Out --}}
<div class="mb-3">
    <label class="form-label">Clock Out</label>
    <div class="input-group">
        <input type="time" id="waktu_keluar" name="waktu_keluar" class="form-control"
               value="{{ old('waktu_keluar', $absensis->waktu_keluar ?? '') }}">
        <button type="button" class="btn btn-danger" id="btn_clock_out">Clock Out</button>
    </div>
</div>



            <button type="submit" class="btn btn-primary">Simpan</button>

        </form>
    </div>
</div>

{{-- SweetAlert Success --}}
@if (session()->has('success'))
    <script>
        $(document).ready(function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
            });
        });
    </script>
@endif

<script>
$(document).ready(function () {

    // Clock In
    $('#btn_clock_in').click(function() {
        let now = new Date();
        let jam = now.getHours().toString().padStart(2,'0');
        let menit = now.getMinutes().toString().padStart(2,'0');
        $('#waktu_masuk').val(`${jam}:${menit}`);
    });

    // Clock Out
    $('#btn_clock_out').click(function() {
        let now = new Date();
        let jam = now.getHours().toString().padStart(2,'0');
        let menit = now.getMinutes().toString().padStart(2,'0');
        $('#waktu_keluar').val(`${jam}:${menit}`);
    });


    function toggleClockFields() {
        let status = $('#status_karyawan').val();
        let disable = (status !== 'Hadir');
        $('#waktu_masuk').prop('disabled', disable);
        $('#waktu_keluar').prop('disabled', disable);
        $('#btn_clock_in').prop('disabled', disable);
        $('#btn_clock_out').prop('disabled', disable);

        if(disable) {
            $('#waktu_masuk').val('');
            $('#waktu_keluar').val('');
        }
    }


    toggleClockFields();


    $('#status_karyawan').on('change', toggleClockFields);
});
</script>


    

@endsection

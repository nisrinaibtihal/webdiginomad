@extends("layout.layout")
@section('title', isset($penilaian) ? 'Edit Penilaian' : 'Tambah Penilaian')
@section('content')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<div class="row">
    <div class="col-xxl-6">
        <div class="card">
            <div class="card-header">
                <h4>{{ isset($penilaian) ? 'Edit Penilaian' : 'Tambah Penilaian' }}</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ isset($penilaian) ? route('penilaians.update', $penilaian->id) : route('penilaians.store') }}" method="POST">
                    @csrf
                    @if(isset($penilaian)) @method('PUT') @endif

                    <div class="mb-3">
    <label class="form-label">Karyawan</label>
    <select name="id_karyawan" class="form-control" required>
        <option value="">-- Pilih Karyawan --</option>
        @foreach($karyawans as $k)
            <option value="{{ $k->id_karyawan }}"
                {{ old('id_karyawan', $penilaians->id_karyawan ?? '') == $k->id_karyawan ? 'selected' : '' }}>
                {{ $k->nama }}
            </option>
        @endforeach
    </select>
</div>


                    <div class="mb-3">
                        <label>Kategori Penilaian</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach(['Kedisiplinan','Kinerja','Kerjasama','Inisiatif','Komunikasi'] as $kategori)
                                <option value="{{ $kategori }}" {{ old('kategori', $penilaian->kategori ?? '') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Skor (1-5)</label>
                        <select name="skor" class="form-control" required>
                            <option value="">-- Pilih Skor --</option>
                            @for($i=1;$i<=5;$i++)
                                <option value="{{ $i }}" {{ old('skor', $penilaian->skor ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tahun </label>
                        <select name="tahun_ajaran" class="form-control" required>
                            <option value="">-- Pilih Tahun --</option>
                            @for($y = date('Y'); $y <= date('Y')+5; $y++)
                                @php $next = $y + 1; $value = $y.'-'.$next; @endphp
                                <option value="{{ $value }}" {{ old('tahun_ajaran', $penilaian->tahun_ajaran ?? '') == $value ? 'selected' : '' }}>{{ $value }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Catatan Positif</label>
                        <textarea name="catatan_positif" class="form-control" rows="2">{{ old('catatan_positif', $penilaian->catatan_positif ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Catatan Perbaikan</label>
                        <textarea name="catatan_perbaikan" class="form-control" rows="2">{{ old('catatan_perbaikan', $penilaian->catatan_perbaikan ?? '') }}</textarea>
                    </div>

                    <input type="hidden" name="id_penilai" value="{{ auth()->user()->id }}">
                    <button type="submit" class="btn btn-primary">{{ isset($penilaian) ? 'Update' : 'Simpan' }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends("layout.layout")

@section('title', 'Gaji')
@section('content')

{{-- Header + Tombol Tambah Data --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="me-auto">Daftar Gaji</h4>

    <a href="{{ route('gajih.create') }}" class="btn btn-primary">
        + Tambah Data
    </a>
</div>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="gajih" class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Karyawan</th>
                                <th>Bulan</th>
                                <th>Tahun</th>
                                <th>Gaji Pokok</th>
                                <th>Tunjangan</th>
                                <th>Potongan</th>
                                <th>Total Gaji</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($gajih as $gaji)
                                <tr>
                                    <td>{{ $gaji->id }}</td>
                                    <td>{{ $gaji->karyawans->nama }}</td>
                                    <td>{{ $gaji->bulan }}</td>
                                    <td>{{ $gaji->tahun }}</td>
                                    <td>{{ $gaji->gaji_pokok }}</td>
                                    <td>{{ $gaji->tunjangan }}</td>
                                    <td>{{ $gaji->potongan }}</td>
                                    <td>{{ $gaji->total_gaji }}</td>

                                    <td>
                                        <a href="{{ route('gajih.edit', $gaji->id) }}" 
                                           class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="{{ route('gajih.destroy', $gaji->id) }}" 
                                              method="POST" 
                                              class="d-inline-block delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
$(function() {

    $('#gajih').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        columnDefs: [
            { orderable: false, targets: 7 } // Kolom aksi tidak bisa sort
        ]
    });

    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        const form = this;

        Swal.fire({
            title: 'Apakah yakin?',
            text: 'Data gaji akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>
@endpush

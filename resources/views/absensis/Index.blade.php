@extends("layout.layout")

@section('title', 'Absen')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="me-auto">Daftar Absensi</h4>

    <a href="{{ route('absensis.create') }}" class="btn btn-primary">
        + Tambah Data
    </a>
</div>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="absensis" class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Karyawan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($absensis as $a)
                                <tr>
                                    <td>{{ $a->id }}</td>
                                    <td>{{ $a->karyawans->nama }}</td>
                                    <td>{{ $a->tanggal }}</td>
                                    <td>{{ $a->status_karyawan }}</td>
                                    <td>{{ $a->waktu_masuk }}</td>
                                    <td>{{ $a->waktu_keluar }}</td>
                                    <td>

                                        <a href="{{ route('absensis.edit', $a->id) }}" 
                                           class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="{{ route('absensis.destroy', $a->id) }}" 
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

    $('#absensis').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        columnDefs: [
            { orderable: false, targets: 6 } 
        ]
    });

    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        const form = this;

        Swal.fire({
            title: 'Apakah yakin?',
            text: 'Data absensi akan dihapus permanen.',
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

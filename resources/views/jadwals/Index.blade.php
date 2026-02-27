@extends("layout.layout")

@section('title', 'Jadwal')

@section('content')

<div class="row mb-3">
    <div class="col-6">
        <h4 class="mt-2">Daftar Jadwal</h4>
    </div>
    <div class="col-6 text-end">
        <a href="{{ route('jadwals.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="jadwals" class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Hari</th>
                                <th>Karyawan</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Deskripsi Tugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($jadwals as $jadwal)
                            <tr>
                                <td>{{ $jadwal->id }}</td>
                                <td>{{ $jadwal->hari }}</td>
                                <td>{{ $jadwal->karyawans->nama }}</td>
                                <td>{{ $jadwal->jam_mulai }}</td>
                                <td>{{ $jadwal->jam_selesai }}</td>
                                <td>{{ $jadwal->keterangan }}</td>

                                <td>
                                    <!-- Edit Button -->
                                    <a href="{{ route('jadwals.edit', $jadwal->id) }}" class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('jadwals.destroy', $jadwal->id) }}" 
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
        $('#jadwals').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });

        // SweetAlert Delete Confirmation
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data jadwal akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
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

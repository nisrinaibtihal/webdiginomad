@extends("layout.layout")

@section('title', 'Karyawan')

@section('content')

<div class="row mb-3">
    <div class="col-6">
        <h4 class="mt-2">Daftar Karyawan</h4>
    </div>
    <div class="col-6 text-end">
        <a href="{{ route('karyawans.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="karyawans" class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Jabatan</th>
                                <th>Email</th>
                                <th>Tempat & Tanggal Lahir</th>
                                <th>Status</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>Alamat</th>
                                <th>Nomor Telepon</th>
                                <th>Tanggal Masuk</th>
                                <th>Foto</th>   
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($karyawans as $karyawan)
                            <tr>
                                <td>{{ $karyawan->id_karyawan }}</td>
                                <td>{{ $karyawan->nama }}</td>
                                <td>{{ $karyawan->NIP }}</td>
                                <td>{{ $karyawan->jabatan }}</td>
                                <td>{{ $karyawan->email }}</td>
                                <td>{{ $karyawan->tempat_tanggal_lahir }}</td>
                                <td>{{ $karyawan->status }}</td>
                                <td>{{ $karyawan->jenis_kelamin }}</td>
                                <td>{{ $karyawan->agama }}</td>
                                <td>{{ $karyawan->alamat }}</td>
                                <td>{{ $karyawan->nomor_telepon }}</td>
                                <td>{{ $karyawan->tanggal_masuk }}</td>
                                <td>
                                    @if ($karyawan->image_path)
                                        <img src="{{ asset('storage/' . $karyawan->image_path) }}"
                                            alt="Foto {{ $karyawan->nama }}"
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                    @else
                                        N/A
                                    @endif
                                <td>
                                    <!-- Edit -->
                                    <a href="{{ route('karyawans.edit', $karyawan->id_karyawan) }}"
                                       class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('karyawans.destroy', $karyawan->id_karyawan) }}"
                                          method="POST" class="d-inline-block delete-form">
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

        $('#karyawans').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            columnDefs: [
                { orderable: false, targets: 12 } // kolom Aksi
            ]
        });

        // SweetAlert Delete Confirm
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data karyawan akan dihapus permanen!',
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

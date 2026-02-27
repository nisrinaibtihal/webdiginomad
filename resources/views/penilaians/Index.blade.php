@extends("layout.layout")
@section('title','Daftar Penilaian')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Daftar Penilaian</h4>
    <a href="{{ route('penilaians.create') }}" class="btn btn-primary">+ Tambah Penilaian</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table id="penilaianTable" class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Karyawan</th>
                    <th>Kategori</th>
                    <th>Skor</th>
                    <th>Tahun </th>
                    <th>Catatan Positif</th>
                    <th>Catatan Perbaikan</th>
                    <th>Penilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penilaians as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->karyawans->nama }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>{{ $p->skor }}</td>
                        <td>{{ $p->tahun_ajaran }}</td>
                        <td>{{ $p->catatan_positif }}</td>
                        <td>{{ $p->catatan_perbaikan }}</td>
                        <td>{{ $p->penilai->name ?? 'Admin' }}</td>
                        <td>
                            <a href="{{ route('penilaians.edit', $p->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('penilaians.destroy', $p->id) }}" method="POST" class="d-inline-block delete-form">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    $('#penilaianTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        columnDefs: [
            { orderable: false, targets: 8 } 
    });


    $('.delete-form').on('submit', function(e){
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Apakah yakin?',
            text: 'Data akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result)=>{
            if(result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush

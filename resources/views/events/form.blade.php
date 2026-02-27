@extends('layout.layout')

@section('title', isset($event) ? 'Edit Event' : 'Tambah Event')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row mb-3">
        <div class="col-12">
            <h4>{{ isset($event) ? 'Edit Event' : 'Tambah Event' }}</h4>
        </div>
    </div>

    <form
        action="{{ isset($event) ? route('events.update', $event->id) : route('events.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @isset($event)
            @method('PUT')
        @endisset

        <div class="row">

            {{-- LEFT --}}
            <div class="col-lg-8">

                <div class="card mb-3">
                    <div class="card-body">
                        <label class="form-label">Nama Event</label>
                        <input type="text"
                               name="nama_event"
                               class="form-control"
                               value="{{ old('nama_event', $event->nama_event ?? '') }}">
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <label class="form-label">Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control">
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5">{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
                    </div>
                </div>
                {{-- Attach Files --}} 
                <div class="card">
                     <div class="card-body"> 
                        <label class="form-label">Resource</label> 
                        <div class="border border-dashed p-4 text-center">
                             <p class="text-muted mb-2">Drop files here or click to upload</p> 
                             <input type="file" name="lampiran[]" multiple class="form-control">
                             </div> </div> </div> 

            </div>

            {{-- RIGHT --}}
            <div class="col-lg-4">

                <div class="card mb-3">
                    <div class="card-body">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="Private">Private</option>
                            <option value="Public">Public</option>
                            <option value="Team">Team</option>
                        </select>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">

                        <div class="mb-2">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control"
                                   value="{{ old('tanggal', $event->tanggal ?? '') }}">
                        </div>

                        <div class="mb-2">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control"
                                   value="{{ old('lokasi', $event->lokasi ?? '') }}">
                        </div>

                        <div>
                            <label>Prioritas</label>
                            <select name="prioritas" class="form-select">
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                            </select>
                        </div>

                    </div>
                </div>
                {{-- MEMBERS --}}
        <div class="card mb-3">
            <div class="card-body">
                <h5>Members</h5>

                <div class="d-flex gap-2 flex-wrap" id="selectedMembers">

                    @if(isset($event))
                        @foreach($event->karyawans as $member)
                            <div id="member-{{ $member->id }}">
                                <input type="hidden" name="members[]" value="{{ $member->id }}">
                                <img src="https://ui-avatars.com/api/?name={{ $member->nama }}"
                                     class="rounded-circle"
                                     width="36"
                                     title="{{ $member->nama }}">
                            </div>
                        @endforeach
                    @endif

                    <button type="button"
                            class="btn btn-light rounded-circle"
                            data-bs-toggle="modal"
                            data-bs-target="#membersModal">
                        +
                    </button>

                </div>
            </div>
        </div>

            </div>
        </div>

        

        {{-- ACTION --}}
        <div class="text-end">
            <a href="{{ route('events.index') }}" class="btn btn-danger">Cancel</a>
            <button type="submit" class="btn btn-success">
                {{ isset($event) ? 'Update Event' : 'Create Event' }}
            </button>
        </div>

    </form>
</div>

{{-- MODAL MEMBERS --}}
<div class="modal fade" id="membersModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Add Members</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="text" class="form-control mb-3" id="searchMember" placeholder="Search member...">

                <div class="list-group">
                    @foreach($karyawans as $karyawan)
                        <div class="list-group-item d-flex justify-content-between align-items-center member-item">
                            <span class="member-name">{{ $karyawan->nama }}</span>
                            <button type="button"
                                    class="btn btn-sm btn-success btn-add-member"
                                    data-id="{{ $karyawan->id }}"
                                    data-nama="{{ $karyawan->nama }}">
                                Add
                            </button>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-add-member').forEach(btn => {
        btn.addEventListener('click', function () {

            const id = this.dataset.id;
            const nama = this.dataset.nama;

            const wrapper = document.createElement('div');
            wrapper.classList.add('d-inline-flex');

            wrapper.innerHTML = `
                <input type="hidden" name="members[]" value="${id}">
                <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(nama)}"
                     class="rounded-circle"
                     width="36"
                     title="${nama}">
            `;

            document.getElementById('selectedMembers').appendChild(wrapper);
        });
    });

});
</script>
@endsection
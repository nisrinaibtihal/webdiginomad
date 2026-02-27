@extends('layout.layout')

@section('title','Event List')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Event List</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('events.create') }}" class="btn btn-success">
                + Add New
            </a>
        </div>
    </div>

    <div class="row">

        @forelse($events as $event)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">

            <div class="card h-100">
                <div class="card-body">

                    {{-- TOP --}}
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">
                            Updated {{ $event->updated_at->diffForHumans() }}
                        </small>

                        <div class="dropdown">
                            <a href="#" class="text-muted" data-bs-toggle="dropdown">
                                <i class="ri-more-2-fill"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="{{ route('events.edit',$event) }}" class="dropdown-item">
                                    Edit
                                </a>
                                <form action="{{ route('events.destroy',$event) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dropdown-item text-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- TITLE --}}
                    <h6 class="fw-semibold mb-1">
                        <a href="{{ route('events.overview') }}"
                        class="text-dark text-decoration-none">
                            {{ $event->nama_event }}
                        </a>
                    </h6>

                    {{-- DESCRIPTION --}}

                    <p class="text-muted small mb-3">
                        {{ Str::limit($event->deskripsi, 60) }}
                    </p>

                    {{-- TASK / PROGRESS (DUMMY) --}}
                    <p class="mb-1 small">
                        Tasks
                        <span class="float-end"> {{ rand(5,20) }}/{{ rand(20,40) }} </span>
                    </p>

                    <div class="progress progress-sm mb-3">
                        <div class="progress-bar bg-success"
                             style="width: {{ rand(30,90) }}%">
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="d-flex justify-content-between align-items-center">

                        {{-- MEMBERS --}}
                        <div class="avatar-group">
                            @foreach($event->karyawans->take(3) as $member)
                                <div class="avatar-group-item">
                                    <img src="https://ui-avatars.com/api/?name={{ $member->nama }}"
                                         class="rounded-circle avatar-xxs"
                                         title="{{ $member->nama }}">
                                </div>
                            @endforeach

                            @if($event->karyawans->count() > 3)
                                <div class="avatar-group-item">
                                    <div class="avatar-xxs rounded-circle bg-light text-primary d-flex align-items-center justify-content-center">
                                        +{{ $event->karyawans->count() - 3 }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- DATE --}}
                        <small class="text-muted">
                            <i class="ri-calendar-line"></i>
                            {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                        </small>

                    </div>

                </div>
            </div>

        </div>
        @empty
        <div class="col-12 text-center text-muted">
            Data event belum tersedia
        </div>
        @endforelse

    </div>
</div>
@endsection
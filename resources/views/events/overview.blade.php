@extends('layout.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card mt-n4 mx-n4">
            <div class="bg-warning-subtle">
                <div class="card-body pb-0 px-4">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md">
                                    <div class="avatar-title bg-white rounded-circle">
                                        <i class="ri-calendar-event-fill text-warning fs-24"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1">{{ $event->nama_event }}</h4>
                                    <div class="hstack gap-3 flex-wrap text-muted">
                                        <div>
                                            <i class="ri-map-pin-line me-1"></i>{{ $event->lokasi }}
                                        </div>
                                        <div class="vr"></div>
                                        <div>
                                            Tanggal :
                                            <span class="fw-medium">
                                                {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                                            </span>
                                        </div>
                                        <div class="vr"></div>
                                        <span class="badge bg-warning rounded-pill">
                                            {{ $event->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-auto">
                            <div class="hstack gap-1">
                                <button class="btn py-0 fs-16"><i class="ri-star-fill"></i></button>
                                <button class="btn py-0 fs-16"><i class="ri-share-line"></i></button>
                                <button class="btn py-0 fs-16"><i class="ri-flag-line"></i></button>
                            </div>
                        </div>
                    </div>

                    {{-- Tabs --}}
                    <ul class="nav nav-tabs-custom border-bottom-0">
                        <li class="nav-item">
                            <a class="nav-link active fw-semibold">Overview</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= CONTENT ================= --}}
<div class="row mt-4">

    {{-- LEFT --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">

                {{-- Summary --}}
                <h6 class="mb-3 text-uppercase text-muted">Summary</h6>
                <p>{{ $event->deskripsi ?? '-' }}</p>

                {{-- Info --}}
                <div class="pt-3 border-top border-top-dashed mt-4">
                    <div class="row gy-3">
                        <div class="col-lg-3 col-sm-6">
                            <p class="mb-1 text-uppercase fw-medium">Create Date</p>
                            <h6>{{ $event->created_at->format('d M Y') }}</h6>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <p class="mb-1 text-uppercase fw-medium">Event Date</p>
                            <h6>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</h6>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <p class="mb-1 text-uppercase fw-medium">Priority</p>
                            <span class="badge bg-danger">High</span>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <p class="mb-1 text-uppercase fw-medium">Status</p>
                            <span class="badge bg-warning">{{ $event->status }}</span>
                        </div>
                    </div>
                </div>

                {{-- Resources --}}
                <div class="pt-3 border-top border-top-dashed mt-4">
                    <h6 class="mb-3 text-uppercase fw-semibold">Resources</h6>

                    <div class="row g-3">
                        @forelse ($event->lampiran ?? [] as $file)
                            @php
                                // Handle jika file berupa array (nested array case)
                                if (is_array($file)) {
                                    $file = $file[0] ?? null;
                                }
                                if (!$file) continue;

                                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                $isPdf = $ext === 'pdf';
                            @endphp

                            <div class="col-xxl-4 col-lg-6">
                                <div class="border rounded p-2">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if ($isImage)
                                                <img src="{{ asset('storage/' . $file) }}" 
                                                     class="avatar-sm rounded" 
                                                     alt="{{ basename($file) }}">
                                            @elseif ($isPdf)
                                                <i class="ri-file-pdf-line fs-3 text-danger"></i>
                                            @else
                                                <i class="ri-file-text-line fs-3 text-muted"></i>
                                            @endif
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden">
                                            <h6 class="fs-14 mb-1 text-truncate">
                                                {{ basename($file) }}
                                            </h6>
                                            <a href="{{ route('events.lampiran.download', ['file' => $file]) }}"
                                               class="text-primary fs-13">
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted">Tidak ada lampiran</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- RIGHT --}}
    <div class="col-xl-4">

        {{-- Skills --}}
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Skills</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-info-subtle text-info">Laravel</span>
                    <span class="badge bg-warning-subtle text-warning">HTML</span>
                    <span class="badge bg-success-subtle text-success">CSS</span>
                </div>
            </div>
        </div>

        {{-- Members --}}
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Members</h5>
            </div>
            <div class="card-body">
                @forelse ($event->karyawans as $k)
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm me-3">
                            <span class="avatar-title bg-success rounded-circle">
                                {{ strtoupper(substr($k->nama, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $k->nama }}</h6>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada member</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection
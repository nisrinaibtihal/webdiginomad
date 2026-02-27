@extends('layout.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Sekolah')
@section('breadcrumb-active', 'Home')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row">
    <div class="col">
        <div class="h-100">

            {{-- Greeting --}}
            <div class="row mb-3 pb-1">
                <div class="col-12">
                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                        <div class="flex-grow-1">
                            <h4 class="fs-16 mb-1">
                                Halo, {{ auth()->user()->name ?? auth()->user()->email ?? 'User' }}!
                            </h4>
                            <p class="text-muted mb-0">
                                Here's what's happening with your garage today.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ROW START --}}
            <div class="row">

                {{-- Card Statistik Kehadiran Hari Ini (FULL WIDTH) --}}
                <div class="col-xl-12 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-1">
                                Statistik Kehadiran Hari Ini
                            </h5>
                            <p class="text-muted mb-4">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>

                            <div class="row text-center justify-content-center">

                                <div class="col-6 col-md-2 mb-3">
                                    <h6>Total Karyawan</h6>
                                    <h3>{{ $totalKaryawan }}</h3>
                                </div>

                                <div class="col-6 col-md-2 mb-3">
                                    <h6>Hadir</h6>
                                    <h3 class="text-success">{{ $hadir }}</h3>
                                </div>

                                <div class="col-6 col-md-2 mb-3">
                                    <h6>Izin</h6>
                                    <h3 class="text-warning">{{ $izin }}</h3>
                                </div>

                                <div class="col-6 col-md-2 mb-3">
                                    <h6>Sakit</h6>
                                    <h3 class="text-info">{{ $sakit }}</h3>
                                </div>

                                <div class="col-6 col-md-2 mb-3">
                                    <h6>Alfa</h6>
                                    <h3 class="text-danger">{{ $alfa }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOTAL KARYAWAN --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                        Total Karyawan
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        {{ $totalKaryawan ?? 0 }}
                                        <span class="text-muted fs-13">Orang</span>
                                    </h4>
                                    <a href="{{ route('karyawans.index') }}" class="text-decoration-underline text-muted">
                                        view Karyawan
                                    </a>
                                </div>

                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle rounded fs-3">
                                        <i class="ri-user-line text-primary"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOTAL JADWAL --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                        Total Schedules
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        {{ $totalJadwal ?? 0 }}
                                        <span class="text-muted fs-13">Jadwal</span>
                                    </h4>
                                    <a href="{{ route('jadwals.index') }}" class="text-decoration-underline text-muted">
                                        View schedules
                                    </a>
                                </div>

                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded fs-3">
                                        <i class="ri-calendar-line text-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOTAL ABSENSI --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                        Total Absences
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        {{ $totalAbsen ?? 0 }}
                                        <span class="text-muted fs-13">Records</span>
                                    </h4>
                                    <a href="{{ route('absensis.index') }}" class="text-decoration-underline text-muted">
                                        View absences
                                    </a>
                                </div>

                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded fs-3">
                                        <i class="ri-file-list-line text-info"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                  {{-- TOTAL Notes --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                        Total Notes Event
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        {{ $totalEvent ?? 0 }}
                                        <span class="text-muted fs-13">Notes</span>
                                    </h4>
                                    <a href="{{ route('events.index') }}" class="text-decoration-underline text-muted">
                                        View notes
                                    </a>
                                </div>

                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded fs-3">
                                        <i class="ri-calendar-line text-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- END ROW --}}

            {{-- FOOTER BANNER --}}
            

            <div class="col-12">
                <div class="card bg-primary">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-sm-8">
                                <h5 class="text-white text-uppercase fw-semibold">
                                    DIGINOMAD
                                </h5>
                                <p class="text-white-50 mb-0">
                                    agensi media independen yang berfokus pada pengembangan strategi digital kreatif untuk membantu brand tumbuh dan memberikan dampak nyata.
                                </p>
                                <div class="mt-3">
                                    
                                
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="text-center mt-3 mt-sm-0">
                                    <i class="ri-tools-fill text-white-50"
                                       style="font-size: 5rem; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    console.log("Dashboard loaded successfully");
</script>
@endpush

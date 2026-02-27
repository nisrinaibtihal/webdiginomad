<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />

    <title>Login | Sistem Manajemen Karyawan</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Manajemen Karyawan">
    <meta name="author" content="Diginomad">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- SweetAlert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Layout config Js -->
    <script src="{{ asset('assets/js/layout.js') }}"></script>

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App Css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Custom Css -->
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
</head>


<body>

   <div class="auth-page-wrapper pt-5">
    <!-- auth page bg -->
    <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
        <div class="bg-overlay"></div>

        <div class="shape">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
            </svg>
        </div>
    </div>

    <!-- auth page content -->
    <div class="auth-page-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mt-sm-5 mb-4 text-white">
                        <div>
                            <a href="{{ route('login') }}" class="d-inline-block auth-logo">
                                <img src="{{ asset('assets/images/logo/logodigi.png') }}" alt="Logo Sekolah" height="40">
                            </a>
                        </div>
                        <h4 class="mt-3 fw-bold text-white">
    Sistem Manajemen Karyawan
</h4>

                        <p class="fs-15 fw-medium mb-0">
                            Diginomad
                        </p>
                    </div>
                </div>
            </div>
            <!-- end row -->


                <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-4">

            <div class="card-body p-4">
                <div class="text-center mt-2">
                    <h5 class="text-primary">Selamat Datang Kembali</h5>
                    <p class="text-muted mb-1">
                        Sistem Informasi Manajemen Karyawan
                    </p>
                    <small class="text-muted">
                        Diginomad
                    </small>
                </div>

                {{-- Alert Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="p-2 mt-4">
                    <form method="POST" action="{{ route('login.authenticate') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input 
                                type="email" 
                                class="form-control @error('email') is-invalid @enderror"
                                id="email" 
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <div class="float-end">
                                <a href="#" class="text-muted">Lupa password?</a>
                            </div>
                            <label class="form-label" for="password-input">Password</label>
                            <div class="position-relative auth-pass-inputgroup">
                                <input 
                                    type="password" 
                                    name="password"
                                    class="form-control pe-5 password-input @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    id="password-input"
                                    required
                                >
                                <button 
                                    class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" 
                                    type="button"
                                >
                                    <i class="ri-eye-fill align-middle"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                name="remember"
                                id="auth-remember-check"
                            >
                            <label class="form-check-label" for="auth-remember-check">
                                Ingat saya
                            </label>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success w-100" type="submit">
                                Masuk
                            </button>
                        </div>

                        {{-- Optional: Social Login --}}
                        <div class="mt-4 text-center">
                            <p class="text-muted mb-2">Atau masuk dengan</p>
                            <div>
                                <button type="button" class="btn btn-primary btn-icon"><i class="ri-facebook-fill"></i></button>
                                <button type="button" class="btn btn-danger btn-icon"><i class="ri-google-fill"></i></button>
                                <button type="button" class="btn btn-dark btn-icon"><i class="ri-github-fill"></i></button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <!-- end card body -->
        </div>
        <!-- end card -->
    </div>
</div>


                        

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script> Velzon. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>
    <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="assets/js/plugins.js"></script>

    <!-- particles js -->
    <script src="assets/libs/particles.js/particles.js"></script>
    <!-- particles app js -->
    <script src="assets/js/pages/particles.app.js"></script>
    <!-- password-addon init -->
    <script src="assets/js/pages/password-addon.init.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

@if ($errors->any())
                    <script>
                    $(document).ready(function() {
                        Swal.fire({
                        title: 'Error!',
                        text: '{{ $errors->first() }}',
                        icon: 'error',
                        confirmButtonText: 'Back'
                        })
                    });
                    </script>
                @endif

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>{{ $title ?? 'Login' }}</title>
    <link rel="stylesheet icon" type="text/css" href="{{ asset('assets/img/ikon.ico') }}">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <style>
        .content-body {
            min-height: 100vh;
            align-items: center;
        }

        #show-password {
            float: right;
            vertical-align: bottom;
            text-align: center;
            margin-top: -33px;
            margin-right: 10px;
            cursor: pointer;
        }
    </style>
</head>

<body class="bg-gradient-light">


    <img src="{{ asset('assets/img/bg-login3.png') }}" class="img-login"
        style="position:absolute;width:100%;height:auto;bottom:0;">

    <div class="container">
        <div class="content-body">
            <div class="col-xl-6 col-lg-6 col-md-6" style="float:right;">
                <div class="card o-hidden border-0 my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg">
                                <div class="p-5">
                                    <div class="text-center">
                                        <img class="img-fluid mb-3" src="{{ asset('assets/img/logo-sda-global.svg') }}"
                                            style="width:60%;">
                                        <h1 class="sfp-semibold text-gray-900" style="font-size:0.91rem;">
                                            Sistem Informasi Asset Management Online SDA
                                        </h1>
                                        <h6 class="h6 text-gray-900 mb-4"></h6>
                                    </div>

                                    {{-- Flash message dari controller (HTML aman karena kita yang set) --}}
                                    @if (session('message'))
                                        {!! session('message') !!}
                                    @endif

                                    <form class="user" method="post" action="{{ route('auth.login') }}">
                                        @csrf
                                        <div class="form-group">
                                            <input type="text"
                                                class="form-control form-control-user @error('nik') is-invalid @enderror"
                                                id="nik" name="nik" placeholder="Nomor Induk Karyawan"
                                                value="{{ old('nik') }}">
                                            @error('nik')
                                                <small class="text-danger pl-3">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <input type="password"
                                                class="form-control form-control-user @error('password') is-invalid @enderror"
                                                id="password" name="password" placeholder="Password">
                                            <i id="show-password" class="fa fa-eye"></i>
                                            @error('password')
                                                <small class="text-danger pl-3">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-dark btn-user btn-block">
                                            <i class="fa fa-sign-in-alt mr-2"></i> Login
                                        </button>
                                    </form>

                                    {{-- Opsi tambahan (komentar seperti CI3) --}}
                                    {{--
                                <hr>
                                <div class="text-center">
                                    <span><a class="small" href="{{ url('auth/forgotPassword') }}">Lupa Password?</a></span>
                                    |
                                    <span><a class="small" href="{{ url('auth/registration') }}">Daftar Sekarang</a></span>
                                </div>
                                --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $('#show-password').on('click', function() {
                    const input = $('#password');
                    if ($(this).hasClass('fa-eye')) {
                        input.attr('type', 'text');
                        $(this).removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        input.attr('type', 'password');
                        $(this).removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });
            </script>
        </div>
    </div>

    <script src="{{ asset('assets/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
</body>

</html>

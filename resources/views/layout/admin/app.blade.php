<!DOCTYPE html>
<html lang="en">

<head>
    {{-- HEAD --}}
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>{{ $title }}</title>
    <link rel="stylesheet icon" type="text/css" href="{{ asset('assets/img/ikon.ico') }}">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

    {{-- chart min js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>

    {{-- lightbox  --}}
    <link rel="stylesheet" href="{{ asset('assets/css/lightbox.min.css') }}">

    <script src="{{ asset('assets/js/jquery-3.5.1.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="{{ asset('assets/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    {{-- Custom styles for this template --}}
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- Custom styles for this page --}}
    <link href="{{ asset('assets/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/select2/dist/css/select2.min.css') }}" rel="stylesheet" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        integrity="sha512-mSYUmp1HYZDFaVKK//63EcZq4iFWFjxSL+Z3T/aCt4IO9Cejm03q3NKKYN6pFQzY0SBOr8h+eCIAZHPXcpZaNw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">
        {{-- SIDEBAR --}}
        {{-- @dd($menu); --}}
        @include('layout.admin.partials.sidebar')

        {{-- CONTENT WRAPPER --}}
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                {{-- TOPBAR --}}
                @include('layout.admin.partials.topbar')

                {{-- CONTENT --}}
                @yield('content')

                {{-- FOOTER --}}
                @include('layout.admin.partials.footer')
            </div>
        </div>
    </div>

    {{-- Scroll to Top Button --}}
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- Logout Modal --}}
    @include('layout.admin.partials.logout-modal')

    {{-- SCRIPTS --}}
    @include('layout.admin.partials.scripts')
    @stack('scripts')

</body>

</html>

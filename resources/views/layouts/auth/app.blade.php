<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Sign in</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link type="text/css" href="{{ asset('assets-admin') }}/vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <link type="text/css" href="{{ asset('assets-admin') }}/vendor/notyf/notyf.min.css" rel="stylesheet">
    <link type="text/css" href="{{ asset('assets-admin') }}/css/volt.css" rel="stylesheet">
</head>
<body>
    <main>
        <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center form-bg-image">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        @yield('content')
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script src="{{ asset('assets-admin') }}/vendor/@popperjs/core/dist/umd/popper.min.js"></script>
    <script src="{{ asset('assets-admin') }}/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets-admin') }}/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets-admin') }}/vendor/notyf/notyf.min.js"></script>
    <script src="{{ asset('assets-admin') }}/js/volt.js"></script>
</body>
</html>

<!doctype html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Dashboard</title>
    <meta name="description" content="Mobilekit HTML Mobile UI Kit">
    <meta name="keywords" content="bootstrap 4, mobile template, cordova, phonegap, mobile, html" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/login/logo ihara.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/login/logo ihara.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="manifest" href="__manifest.json">
    @yield('custom_styles')
</head>
<style>
    .swal2-container {
        z-index: 9999 !important;
    }

    /* Card gradient merah untuk sakit */
    .gradasired {
        background: linear-gradient(45deg, #ff0707, #ff4800) !important;
        color: white !important;
    }

    .gradasired .presencetitle {
        color: white !important;
        font-weight: bold;
    }

    /* Card gradient kuning untuk sakit */
    .gradasiyellow {
        background: linear-gradient(45deg, #ffc107, #ff9800) !important;
        color: white !important;
    }

    .gradasiyellow .presencetitle {
        color: white !important;
        font-weight: bold;
    }

    .gradasiyellow .presencedetail span {
        color: rgba(255, 255, 255, 0.9) !important;
        font-size: 0.9rem;
    }

    /* Ensure existing green card styling */
    .gradasigreen {
        background: linear-gradient(45deg, #28a745, #20c997) !important;
        color: white !important;
    }

    .gradasigreen .presencetitle {
        color: white !important;
        font-weight: bold;
    }

    .gradasiorange {
        background: linear-gradient(45deg, #cd3d00, #fd8a37) !important;
        color: white !important;
    }

    .gradasiorange .presencetitle {
        color: white !important;
        font-weight: bold;
    }

    /* Custom Modal Styling */
    .modal {
        z-index: 9999 !important;
        /* Z-index tertinggi */
    }

    .modal-backdrop {
        z-index: 9998 !important;
        /* Backdrop di bawah modal tapi di atas konten */
        backdrop-filter: blur(10px) !important;
        /* Blur effect */
        -webkit-backdrop-filter: blur(10px) !important;
        /* Safari support */
        background-color: rgba(0, 0, 0, 0.6) !important;
        /* Semi transparent */
    }

    /* Blur background ketika modal aktif */
    body.modal-open .main-content,
    body.modal-open .section,
    body.modal-open #user-section,
    body.modal-open #menu-section,
    body.modal-open #presence-section {
        filter: blur(8px);
        transition: filter 0.3s ease;
    }

    /* Modal content styling untuk memastikan tetap sharp */
    .modal-content {
        backdrop-filter: none !important;
        filter: none !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        border-radius: 15px;
        border: none;
    }

    /* Modal dialog positioning */
    .modal-dialog {
        margin: auto;
        display: flex;
        align-items: center;
        min-height: 100vh;
        z-index: 10000 !important;
    }

    /* Ensure modal covers full screen */
    .modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    /* Custom modal header */
    .modal-header {
        border-bottom: 1px solid #e9ecef;
        border-radius: 15px 15px 0 0;
    }

    /* Custom modal body */
    .modal-body {
        padding: 2rem;
        text-align: center;
    }

    /* Button styling */
    .modal-footer .btn {
        border-radius: 25px;
        padding: 10px 25px;
        font-weight: 600;
        min-width: 80px;
    }

    .btn-success {
        background: linear-gradient(45deg, #28a745, #20c997);
        border: none;
    }

    .btn-danger {
        background: linear-gradient(45deg, #dc3545, #fd7e14);
        border: none;
    }
</style>

<body style="background-color:#e9ecef;">

    <!-- loader -->
    <div id="loader">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- * loader -->

    @yield('header')

    <!-- App Capsule -->
    <div id="appCapsule">
        @yield('content')
    </div>
    <!-- * App Capsule -->


    @include('layouts.bottomNav')



    @include('layouts.script')

    @yield('custom_scripts')


</body>

</html>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>{{ $pageTitle ?? 'ADMIN' }} - Panel - CCLETLAX</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    @stack('styles')
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    @include('AuthUser.components.preloader')
    @include('AuthUser.includes.slidebar')
    @include('AuthUser.includes.header')

    @yield('content')

    @include('AuthUser.includes.footer')
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
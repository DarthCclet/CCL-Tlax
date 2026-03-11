@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">
@endpush

@section('content')
    pagina de juridico
@endsection

@push('scripts')
    <script src="{{ asset('resources/admin/js/plugins/apexcharts.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/pages/dashboard-default.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('resources/admin/js/pcoded.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/feather.min.js') }}"></script>

    <script>layout_change('light');</script>
    <script>change_box_container('false');</script>
    <script>layout_rtl_change('false');</script>
    <script>preset_change("preset-1");</script>
    <script>font_change("Public-Sans");</script>
@endpush
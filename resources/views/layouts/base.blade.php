<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant System Management</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/nucleo-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nucleo-svg.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}">

    @livewireStyles
</head>
<body class="{{ in_array(Route::currentRouteName(), ['login','password.forgot','reset-password']) ? 'bg-gray-200' : 'g-sidenav-show' }}">

@if(in_array(Route::currentRouteName(), ['login','password.forgot','reset-password']))
    {{-- Guest pages (login, forgot password, reset password) --}}
    @yield('content')
@else
    {{-- Authenticated pages --}}
    <x-navbars.sidebar /> {{-- Hii inarender sidebar kutoka views/components/navbars/sidebar.blade.php --}}
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth /> {{-- Auth navbar --}}
        @yield('content')
        <x-footers.auth /> {{-- Footer kwa pages za authenticated --}}
    </main>
    <x-plugins />
@endif

<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>

</script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets') }}/js/material-dashboard.min.js?v=3.0.0"></script>
@livewireScripts
</body>
</html>

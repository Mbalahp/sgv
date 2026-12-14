{{-- Layout público principal. --}}
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BigBoost">
    <title>@yield('title', 'Site')</title>
    <link rel="icon" href="{{ asset('siteAssets/images/favicon/1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/color1.css') }}">
    @stack('styles')
</head>
<body>
    <div class="loader-wrapper">
       
    </div>
    @include('layouts.site.header')
    @include('layouts.site.navbar')
    @yield('content')
    @include('layouts.site.footer')
    <script src="{{ asset('siteAssets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('siteAssets/js/menu.js') }}"></script>
    <script src="{{ asset('siteAssets/js/slick.js') }}"></script>
    <script src="{{ asset('siteAssets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('siteAssets/js/timer.js') }}"></script>
    <script src="{{ asset('siteAssets/js/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('siteAssets/js/script.js') }}"></script>
    <script src="{{ asset('siteAssets/js/modal.js') }}"></script>
    @stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    {{-- copia para aqui os <link> CSS do main.blade.php --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('build/assets/img/favicon.png') }}">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('build/assets/img/apple-touch-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->

    <!-- animation CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/animate.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="preload" href="{{ asset('build/assets/plugins/tabler-icons/fonts/tabler-icons.woff2?v3.34.0') }}"
        as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/tabler-icons/tabler-icons.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('build/assets/plugins/flatpickr/flatpickr.min.css') }}">
</head>
<body class="account-page">
    <div class="main-wrapper">
        @yield('content')
    </div>
    {{-- copia para aqui os <script> do main.blade.php --}}
</body>
</html>
{{-- Página de erro 404. --}}
@extends('layouts.admin.main')
@section('title', 'Error 404')
@section('body_class', 'error-page')

@section('content')
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="error-box pb-4 text-center">
            <div class="error-img">
                <img src="{{ asset('build/assets/img/authentication/error-404.png') }}" class="img-fluid" alt="Img">
            </div>
            <h3 class="h2 mb-3">Oops, something went wrong</h3>
            <p>Error 404 Page not found. Sorry the page you looking for
                doesn’t exist or has been moved</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection
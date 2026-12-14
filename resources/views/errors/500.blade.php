{{-- Página de erro 500. --}}
@extends('layouts.admin.main')
@section('title', 'Error 500')
@section('body_class', 'error-page')

@section('content')
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="error-box pb-4 text-center">
            <div class="error-img">
                <img src="{{ asset('build/assets/img/authentication/error-500.png') }}" class="img-fluid" alt="Img">
            </div>
            <h3 class="h2 mb-3">Oops, something went wrong</h3>
            <p>Server Error 500. We apologise and are fixing the problem
                Please try again at a  later stage</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/simplebar/simplebar.min.js') }}"></script>
@endpush

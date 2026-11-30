@extends('layouts.blank.blank')
@section('title', 'Under Maintenance')
@section('body_class', 'error-page')

@section('content')
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="error-box pb-4">
            <div class="error-img">
                <img src="{{ asset('build/assets/img/authentication/under-maintenance.png') }}" class="img-fluid" alt="Img">
            </div>
            <h3 class="h2 mb-3">We are Under Maintenance</h3>
            <p>Sorry for any inconvenience caused, we have almost done
                Will get back soon!</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/simplebar/simplebar.min.js') }}"></script>
@endpush

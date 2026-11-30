@extends('layouts.main')
@section('title', 'UI Lightbox')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/lightbox/glightbox.min.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Light Box</h4>
            </div>
        </div>

    <!-- start row -->
    <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Single Image Lightbox</h5>
                </div>
                <div class="card-body pb-1">

                    <!-- start row -->
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <a href="{{ asset('build/assets/img/media/img-01.jpg') }}" class="image-popup">
                                <img src="{{ asset('build/assets/img/media/img-01.jpg') }}" class="img-fluid" alt="image">
                            </a>
                        </div> <!-- end col -->

                        <div class="col-md-4 mb-3">
                            <a href="{{ asset('build/assets/img/media/img-02.jpg') }}" class="image-popup">
                                <img src="{{ asset('build/assets/img/media/img-02.jpg') }}" class="img-fluid" alt="image">
                            </a>
                        </div> <!-- end col -->

                    </div>
                    <!-- end row -->

                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Image with Description</h5>
                </div>
                <div class="card-body pb-1">

                    <!-- start row -->
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <a href="{{ asset('build/assets/img/media/img-03.jpg') }}" class="image-popup-desc" data-title="Title 01" data-description="Lorem ipsum dolor sit amet, consectetuer adipiscing elit">
                                <img src="{{ asset('build/assets/img/media/img-03.jpg') }}" class="img-fluid" alt="work-thumbnail">
                            </a>
                        </div> <!-- end col -->

                        <div class="col-md-4 mb-3">
                            <a href="{{ asset('build/assets/img/media/img-04.jpg') }}" class="image-popup-desc" data-title="Title 02" data-description="Lorem ipsum dolor sit amet, consectetuer adipiscing elit">
                                <img src="{{ asset('build/assets/img/media/img-04.jpg') }}" class="img-fluid" alt="work-thumbnail">
                            </a>
                        </div> <!-- end col -->

                        <div class="col-md-4 mb-3">
                            <a href="{{ asset('build/assets/img/media/img-05.jpg') }}" class="image-popup-desc" data-title="Title 03" data-description="Lorem ipsum dolor sit amet, consectetuer adipiscing elit">
                                <img src="{{ asset('build/assets/img/media/img-05.jpg') }}" class="img-fluid" alt="work-thumbnail">
                            </a>
                        </div> <!-- end col -->

                    </div>
                    <!-- end row -->

                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

    </div>
    <!-- end row -->

    </div>
    <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
        <p class="mb-0 text-gray-9">2014 - 2026 &copy; DreamsPOS. All Right Reserved</p>
        <p>Designed &amp; Developed by <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/lightbox/glightbox.min.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/lightbox/lightbox.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Chart Flot')
@section('page_class', 'cardhead')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    <div class="content">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Flot Chart</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Flot Charts</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- /Page Header -->


        <div class="row">

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Bar Chart</div>
                    </div>
                    <div class="card-body  chart-set">
                        <div class="h-250" id="flotBar1"></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Bar Chart</div>
                    </div>
                    <div class="card-body chart-set">
                        <div  class="h-250" id="flotBar2"></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Line  Chart</div>
                    </div>
                    <div class="card-body chart-set">
                        <div  class="h-250" id="flotLine1" ></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Line ChartPOints</div>
                    </div>
                    <div class="card-body chart-set">
                        <div class="h-250" id="flotLine2" ></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Area Chart</div>
                    </div>
                    <div class="card-body chart-set">
                        <div class="h-250" id="flotArea1" ></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Area Chart Points</div>
                    </div>
                    <div class="card-body chart-set">
                        <div class="h-250" id="flotArea2" ></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Pie Chart</div>
                    </div>
                    <div class="card-body chart-set">
                        <div class="h-250" id="flotPie1" ></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Donut Chart</div>
                    </div>
                    <div class="card-body chart-set">
                        <div class="h-250" id="flotPie2"></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->

        </div>

    </div>
    <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
        <p class="mb-0 text-gray-9">2014 - 2026 &copy; DreamsPOS. All Right Reserved</p>
        <p>Designed &amp; Developed by <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/flot/chart-data.js') }}"></script>
@endpush

{{-- Componente de alerta. --}}
@extends('layouts.admin.main')
@section('title', 'Error 404')
@section('body_class', 'error-page')

@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <h4>Alerts</h4>
                </div>
            </div>
            <!-- start row -->
            <div class="row">

                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Default Alert</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success" role="alert">
                                <strong>Success - </strong> A simple success alert—check it out!
                            </div>
                        </div> <!-- end card body -->
                    </div> <!-- end card -->
                </div> <!-- end col -->


            @endsection

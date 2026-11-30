@extends('layouts.main')
@section('title', 'Edit Warehouse')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/demo.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Warehouse</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('warehouses/' . ($warehouse->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Warehouse <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="warehouse" value="{{ old('warehouse', $warehouse->warehouse ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                                <select class="select" name="contact_person">
                                    <option>Select</option>
                                    <option selected>Steven</option>
                                    <option>Gravely</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $warehouse->email ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $warehouse->phone ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Phone(Work)</label>
                                <input type="text" class="form-control" name="phone_work" value="{{ old('phone_work', $warehouse->phone_work ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="address" value="{{ old('address', $warehouse->address ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-10 col-10">
                            <div class="mb-3">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <select class="select" name="city">
                                    <option>Select</option>
                                    <option selected>Varrel</option>
                                    <option>Los Angels</option>
                                    <option>Munich</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-10 col-10">
                            <div class="mb-3">
                                <label class="form-label">State <span class="text-danger">*</span></label>
                                <select class="select" name="state">
                                    <option>Select</option>
                                    <option selected>Bavaria</option>
                                    <option>New York City</option>
                                    <option>California</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-10 col-10">
                            <div class="mb-3">
                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                <select class="select" name="country">
                                    <option>Select</option>
                                    <option selected>Germany</option>
                                    <option>Mexico</option>
                                    <option>United States</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="postal_code" value="{{ old('postal_code', $warehouse->postal_code ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-0">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <span class="status-label">Status</span>
                                    <input type="checkbox" id="users6" class="check" checked>
                                    <label for="users6" class="checktoggle mb-0"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('warehouses') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/intltelinput/js/intlTelInput.js') }}"></script>
@endpush

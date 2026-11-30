@extends('layouts.main')
@section('title', 'Edit Payroll')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Payroll</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('employee-salaries/' . ($employee_salary->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Select Employee <span>*</span></label>
                                <select class="select select2" name="select_employee">
                                    <option>Select</option>
                                    <option selected>Carl Evans</option>
                                    <option>Minerva Rameriz</option>
                                    <option>Robert Lamon</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-title">
                            <h5 class="mb-2">Salary Information</h5>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Basic Salary <span>*</span></label>
                                <input type="text" class="text-form form-control" name="basic_salary" value="{{ old('basic_salary', $employee_salary->basic_salary ?? '') }}">
                        </div>
                        <div class="mb-3 pb-3 border-bottom">
                            <p class="fw-semibold text-gray-9 mb-2">Status</p>
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="Radio" id="Radio-sm3" checked>
                                    <label class="form-check-label" for="Radio-sm3">
                                        Paid
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="Radio" id="Radio-sm4">
                                    <label class="form-check-label" for="Radio-sm4">
                                        Unpaid
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="payroll-title">
                            <p class="fw-semibold text-gray-9 mb-2">Allowances</p>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">HRA Allowance <span>*</span></label>
                                <input type="text" class="form-control" name="hra_allowance" value="{{ old('hra_allowance', $employee_salary->hra_allowance ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Conveyance <span>*</span></label>
                                <input type="text" class="form-control" name="conveyance" value="{{ old('conveyance', $employee_salary->conveyance ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Medical Allowance <span>*</span></label>
                                <input type="text" class="form-control" name="medical_allowance" value="{{ old('medical_allowance', $employee_salary->medical_allowance ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Bonus <span>*</span></label>
                                <input type="text" class="form-control" name="bonus" value="{{ old('bonus', $employee_salary->bonus ?? '') }}">
                            </div>
                        </div>
                        <div class="d-flex align-items-end border-bottom mb-3">
                            <div class="mb-3 flex-grow-1">
                                <label class="form-label">Others</label>
                                <input type="text" class="text-form form-control" name="others" value="{{ old('others', $employee_salary->others ?? '') }}">
                            </div>
                            <div class="subadd-btn mb-3 ms-3">
                                <a href="#" class="btn btn-icon btn-secondary btn-add"><i class="ti ti-circle-plus fs-16"></i></a>
                            </div>
                        </div>
                        <div class="payroll-title">
                            <p class="fw-semibold text-gray-9 mb-2">Deductions</p>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">PF <span>*</span></label>
                                <input type="text" class="form-control" name="pf" value="{{ old('pf', $employee_salary->pf ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Professional Tax <span>*</span></label>
                                <input type="text" class="form-control" name="professional_tax" value="{{ old('professional_tax', $employee_salary->professional_tax ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">TDS <span>*</span></label>
                                <input type="text" class="form-control" name="tds" value="{{ old('tds', $employee_salary->tds ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Loans & Others <span>*</span></label>
                                <input type="text" class="form-control" name="loans_others" value="{{ old('loans_others', $employee_salary->loans_others ?? '') }}">
                            </div>
                        </div>
                        <div class="d-flex align-items-end border-bottom mb-3">
                            <div class="mb-3 flex-grow-1">
                                <label class="form-label">Others</label>
                                <input type="text" class="text-form form-control" name="others_2" value="{{ old('others_2', $employee_salary->others_2 ?? '') }}">
                            </div>
                            <div class="subadd-btn mb-3 ms-3">
                                <a href="#" class="btn btn-icon btn-secondary btn-add"><i class="ti ti-circle-plus fs-16"></i></a>
                            </div>
                        </div>
                        <div class="payroll-title">
                            <p class="fw-semibold text-gray-9 mb-2">Deductions</p>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Total Allowance <span>*</span></label>
                                <input type="text" class="form-control" name="total_allowance" value="{{ old('total_allowance', $employee_salary->total_allowance ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Total Deduction <span>*</span></label>
                                <input type="text" class="form-control" name="total_deduction" value="{{ old('total_deduction', $employee_salary->total_deduction ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Net Salary <span>*</span></label>
                                <input type="text" class="form-control" name="net_salary" value="{{ old('net_salary', $employee_salary->net_salary ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center justify-content-end">
                                <button type="button" class="btn btn-previw me-2">Preview</button>
                                <button type="button" class="btn btn-reset me-2">Reset</button>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('employee-salaries') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

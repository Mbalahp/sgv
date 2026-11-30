@extends('layouts.main')
@section('title', 'Weekdays Defeniton')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Weekdays Defeniton</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('shifts') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-add-shift-info-tab" data-bs-toggle="pill" data-bs-target="#pills-add-shift-info" type="button" role="tab" aria-controls="pills-add-shift-info" aria-selected="true">Shift Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-add-break-tab" data-bs-toggle="pill" data-bs-target="#pills-add-break" type="button" role="tab" aria-controls="pills-add-break" aria-selected="false">Break Timings</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-add-shift-info" role="tabpanel" aria-labelledby="pills-add-shift-info-tab">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Shift <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control" name="shift" value="{{ old('shift') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="from" value="{{ old('from') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="to" value="{{ old('to') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Weekoff <span class="text-danger"> *</span></label>
                                        <select class="select" name="weekoff">
                                            <option>Select</option>
                                            <option>Sunday, Monday</option>
                                            <option>Saturday, Sunday</option>
                                            <option>Tuesday, Saturday</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div>
                                        <h5 class="mb-2">Weekdays Defeniton</h5>
                                        <div class="table-responsive table-borderless bg-light border rounded p-3">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="ps-0">Days</th>
                                                        <th class="text-center">Weeks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day1" class="check" checked>
                                                                <label for="day1" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Monday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day2" class="check">
                                                                <label for="day2" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Tuesday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day3" class="check">
                                                                <label for="day3" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Wednesday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day4" class="check">
                                                                <label for="day4" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Thursday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day5" class="check">
                                                                <label for="day5" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Friday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day6" class="check">
                                                                <label for="day6" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Saturday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="day7" class="check">
                                                                <label for="day7" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Sunday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox">
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mb-3 mt-3 custom-form-check">
                                            <label class="checkboxs modal-table-check">
                                                <input type="checkbox">
                                                <span class="checkmarks"></span>
                                                Recurring Shift
                                            </label>
                                        </div>
                                        <div class="m-0">
                                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                                <span class="status-label">Status</span>
                                                <input type="checkbox" id="user6" class="check" checked>
                                                <label for="user6" class="checktoggle mb-0"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-add-break" role="tabpanel" aria-labelledby="pills-add-break-tab">
                            <div class="break-title">
                                <h4>Morning Break</h4>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="from_2" value="{{ old('from_2') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="to_2" value="{{ old('to_2') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="break-title">
                                <h4>Lunch</h4>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="from_3" value="{{ old('from_3') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="to_3" value="{{ old('to_3') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="break-title">
                                <h4>Evening Break</h4>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="from_4" value="{{ old('from_4') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="-- : -- : --" name="to_4" value="{{ old('to_4') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="input-blocks summer-description-box mb-0">
                                <label>Description</label>
                                <textarea class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('shifts') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

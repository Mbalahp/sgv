@extends('layouts.main')
@section('title', 'Edit Shift')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Shift</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('shifts/' . ($shift->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-pills mb-3" id="pills-tab2" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-edit-shift-info-tab" data-bs-toggle="pill" data-bs-target="#pills-edit-shift-info" type="button" role="tab" aria-controls="pills-edit-shift-info" aria-selected="true">Shift Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-edit-break-tab" data-bs-toggle="pill" data-bs-target="#pills-edit-break" type="button" role="tab" aria-controls="pills-edit-break" aria-selected="false">Break Timings</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent2">
                        <div class="tab-pane fade show active" id="pills-edit-shift-info" role="tabpanel" aria-labelledby="pills-edit-shift-info-tab">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-blocks">
                                        <label class="form-label">Shift Name <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control" name="shift_name" value="{{ old('shift_name', $shift->shift_name ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="09:00:00 AM" name="from" value="{{ old('from', $shift->from ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="06:00:00 PM" name="to" value="{{ old('to', $shift->to ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Weekoff <span class="text-danger"> *</span></label>
                                        <select class="select" name="weekoff">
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
                                                                <input type="checkbox" id="days1" class="check" checked>
                                                                <label for="days1" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Monday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="days2" class="check" checked>
                                                                <label for="days2" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Tuesday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="days3" class="check" checked>
                                                                <label for="days3" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Wednesday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    1st
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    2nd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    3rd
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="days4" class="check" checked>
                                                                <label for="days4" class="checktoggle"></label>
                                                                <span class="status-label ms-2">Thursday</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-end">
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    All
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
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
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    4th
                                                                </label>
                                                                <label class="checkboxs modal-table-check">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                    5th
                                                                </label>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="status-toggle modal-status d-flex align-items-center">
                                                                <input type="checkbox" id="days5" class="check">
                                                                <label for="days5" class="checktoggle"></label>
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
                                                                <input type="checkbox" id="days6" class="check">
                                                                <label for="days6" class="checktoggle"></label>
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
                                                                <input type="checkbox" id="days7" class="check">
                                                                <label for="days7" class="checktoggle"></label>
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
                                                <input type="checkbox" checked>
                                                <span class="checkmarks"></span>
                                                Recurring Shift
                                            </label>
                                        </div>

                                        <div class="m-0">
                                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                                <span class="status-label">Status</span>
                                                <input type="checkbox" id="users6" class="check" checked>
                                                <label for="users6" class="checktoggle mb-0"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-edit-break" role="tabpanel" aria-labelledby="pills-edit-break-tab">
                            <div class="break-title">
                                <h4>Morning Break</h4>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="09:00:00 AM" name="from_2" value="{{ old('from_2', $shift->from_2 ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="06:00:00 PM" name="to_2" value="{{ old('to_2', $shift->to_2 ?? '') }}">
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
                                            <input type="text" class="form-control timepicker" placeholder="09:00:00 AM" name="from_3" value="{{ old('from_3', $shift->from_3 ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="06:00:00 PM" name="to_3" value="{{ old('to_3', $shift->to_3 ?? '') }}">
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
                                            <input type="text" class="form-control timepicker" placeholder="09:00:00 AM" name="from_4" value="{{ old('from_4', $shift->from_4 ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control timepicker" placeholder="06:00:00 PM" name="to_4" value="{{ old('to_4', $shift->to_4 ?? '') }}">
                                            <span class="cus-icon"><i data-feather="clock" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="input-blocks summer-description-box mb-0">
                                <label>Description</label>
                                <textarea class="form-control" rows="3" name="description">{{ old('description', $shift->description ?? '') }}</textarea>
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

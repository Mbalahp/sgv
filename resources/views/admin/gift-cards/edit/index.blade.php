@extends('layouts.main')
@section('title', 'Edit Gift Card')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Gift Card</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('gift-cards/' . ($gift_card->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Gift Card<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="gift_card" value="{{ old('gift_card', $gift_card->gift_card ?? '') }}">
                    </div>


                        <div class="mb-3 add-product">
                            <div class="add-newplus">
                                <label class="form-label">Customer<span class="text-danger ms-1">*</span></label>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add_customer"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add
                                        New</span></a>
                            </div>
                            <select class="select" name="customer">
                                <option>Select</option>
                                <option selected>Carl Evans</option>
                                <option>Minerva Rameriz</option>
                                <option>Robert Lamon</option>
                            </select>
                        </div>


                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Issued Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Dec 2024" name="issued_date" value="{{ old('issued_date', $gift_card->issued_date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Expiry Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Jan 2026" name="expiry_date" value="{{ old('expiry_date', $gift_card->expiry_date ?? '') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Amount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="amount" value="{{ old('amount', $gift_card->amount ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Balance<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="balance" value="{{ old('balance', $gift_card->balance ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user3" class="check">
                            <label for="user3" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('gift-cards') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

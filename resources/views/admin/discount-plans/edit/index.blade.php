@extends('layouts.main')
@section('title', 'Edit Discount Plan')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Discount Plan</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('discount-plans/' . ($discount_plan->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Plan Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="plan_name" value="{{ old('plan_name', $discount_plan->plan_name ?? '') }}">
                    </div>
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Customer<span class="text-danger ms-1">*</span></label>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add_customer"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add
                                    New</span></a>
                        </div>
                        <select class="select" name="customer">
                            <option>Select</option>
                            <option selected>All Customers</option>
                            <option>Members Only</option>
                            <option>High-Spending Customers</option>
                        </select>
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
                    <a href="{{ url('discount-plans') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

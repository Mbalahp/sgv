@extends('layouts.main')
@section('title', 'Add Variant')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Variant</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('variant-attributes') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Variant<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="variant" value="{{ old('variant') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Values<span class="text-danger ms-1">*</span></label>
                        <input class="fs-14 bg-secondary-transparent" type="text" data-role="tagsinput"  name="specialist" value="{{ old('values') }}">
                        <span class="tag-text mt-2 d-flex">Enter value separated by comma</span>
                    </div>
                    <div class="mb-0 mt-4">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user2" class="check" checked="">
                            <label for="user2" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('variant-attributes') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/js/tagsinput.js') }}"></script>
@endpush

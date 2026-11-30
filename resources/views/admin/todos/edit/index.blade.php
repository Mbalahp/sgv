@extends('layouts.main')
@section('title', 'Edit Todo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Todo</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('todos/' . ($todo->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Todo Title<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="todo_title" value="{{ old('todo_title', $todo->todo_title ?? '') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Tag<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="tag">
                                    <option>Select</option>
                                    <option selected>Internal</option>
                                    <option>Projects</option>
                                    <option>Meetings</option>
                                    <option>Reminder</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Priority<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="priority">
                                    <option>Select</option>
                                    <option>Medium</option>
                                    <option selected>High</option>
                                    <option>Low</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Descriptions<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" rows="3" name="descriptions">{{ old('descriptions', $todo->descriptions ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Add Assignee<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="add_assignee">
                                    <option>Select</option>
                                    <option selected>Sophie</option>
                                    <option>Cameron</option>
                                    <option>Doris</option>
                                    <option>Rufana</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-0">
                                <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="status">
                                    <option>Select</option>
                                    <option selected>Completed</option>
                                    <option>Pending</option>
                                    <option>Onhold</option>
                                    <option>Inprogress</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('todos') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

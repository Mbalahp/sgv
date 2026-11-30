@extends('layouts.main')
@section('title', 'Blog Tag')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Blog Tags</h4>
                    <h6>Manage your blog tags</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('build/assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('build/assets/img/icons/excel.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
                <div class="page-btn">
                    <a href="{{ url('blog-tags/create') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add Tags</a>
                </div>
            </ul>
        </div>

        <!-- /product list -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <div class="search-set">
                    <div class="search-input">
                        <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                    </div>
                </div>
                <div class="d-flex table-dropdown my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white btn-md d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            Sort By : Latest
                        </a>
                        <ul class="dropdown-menu  dropdown-menu-end p-3">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded-1">Latest</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded-1">Desending</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox" id="select-all">
                                    </div>
                                </th>
                                <th>Tags</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">PointOfSale</td>
                                <td>12 Sep 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Business</td>
                                <td>24 Oct 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">RetailTech</td>
                                <td>18 Feb 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">POSIntegration</td>
                                <td>17 Oct 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Payments</td>
                                <td>20 Jul 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Software</td>
                                <td>10 Apr 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Software Tips</td>
                                <td>29 Aug 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Features</td>
                                <td>22 Feb 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Budgeting</td>
                                <td>03 Nov 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td class="text-dark">Benefits</td>
                                <td>17 Dec 2024</td>

                                <td><span class="badge badge-success"><i class="ti ti-point-filled"></i>Active</span></td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="{{ url('blog-tags/1/edit') }}" class="p-2 d-flex align-items-center border rounded me-2"><i class="ti ti-edit"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" class="p-2 d-flex align-items-center border rounded"><i class="ti ti-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /product list -->

    </div>
    <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
        <p class="mb-0 text-gray-9">2014 - 2026 &copy; DreamsPOS. All Right Reserved</p>
        <p>Designed &amp; Developed by <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
    </div>



    <!-- delete modal -->
    <div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content p-5 px-3 text-center">
                    <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i class="ti ti-trash fs-24 text-danger"></i></span>
                    <h4 class="fs-20 text-gray-9 fw-bold mb-2 mt-1">Delete Tag</h4>
                    <p class="text-gray-6 mb-0 fs-16">Are you sure you want to delete tag?</p>
                    <div class="modal-footer-btn mt-3 d-flex justify-content-center">
                        <button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</button>
                    </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- /Delete Modal -->

    <!-- Add Tag -->

    <!-- /Add Tag -->

    <!-- Edit Tag -->

    <!-- /Edit Tag -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/js/datatable.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
    <script src="{{ asset('build/assets/js/tagsinput.js') }}"></script>
@endpush

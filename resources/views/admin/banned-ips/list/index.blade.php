@extends('layouts.main')
@section('title', 'Ban IP Address')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content settings-content">
        <div class="page-header settings-pg-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Settings</h4>
                    <h6>Manage your settings on portal</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-xl-12">
                 <div class="settings-wrapper d-flex">
                    <div class="settings-sidebar" id="sidebar2">
                        <div class="sidebar-inner slimscroll">
                            <div id="sidebar-menu5" class="sidebar-menu">
                                <h4 class="fw-bold fs-18 mb-2 pb-2">Settings</h4>
                                <ul>
                                    <li class="submenu-open">
                                        <ul>
                                            <li class="submenu">
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-settings fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">General Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('general-settings') }}">Profile</a></li>
                                                    <li><a href="{{ url('security-settings') }}">Security</a></li>
                                                    <li><a href="{{ url('notification') }}">Notifications</a></li>
                                                    <li><a href="{{ url('connected-apps') }}">Connected Apps</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu">
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-world fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">Website Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('system-settings') }}">System Settings</a></li>
                                                    <li><a href="{{ url('company-settings') }}">Company Settings </a></li>
                                                    <li><a href="{{ url('localization-settings') }}">Localization</a></li>
                                                    <li><a href="{{ url('prefixes') }}">Prefixes</a></li>
                                                    <li><a href="{{ url('preference') }}">Preference</a></li>
                                                    <li><a href="{{ url('appearance') }}">Appearance</a></li>
                                                    <li><a href="{{ url('social-authentication') }}">Social Authentication</a></li>
                                                    <li><a href="{{ url('language-settings') }}">Language</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu">
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-device-mobile fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">App Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('invoice-settings') }}">Invoice Settings</a></li>
                                                    <li><a href="{{ url('invoice-templates') }}">Invoice Templates</a></li>
                                                    <li><a href="{{ url('printers') }}">Printer </a></li>
                                                    <li><a href="{{ url('pos-settings') }}">POS</a></li>
                                                    <li><a href="{{ url('signatures') }}">Signatures</a></li>
                                                    <li><a href="{{ url('custom-fields') }}">Custom Fields</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu">
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-device-desktop fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">System Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li class="submenu submenu-two"><a href="javascript:void(0);">Email<span class="menu-arrow inside-submenu"></span></a>
                                                        <ul>
                                                            <li><a href="{{ url('email-settings') }}">Email Settings</a></li>
                                                            <li><a href="{{ url('email-templates') }}">Email Templates</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="submenu submenu-two"><a href="javascript:void(0);">SMS<span class="menu-arrow inside-submenu"></span></a>
                                                        <ul>
                                                            <li><a href="{{ url('sms-settings') }}">SMS Settings</a></li>
                                                            <li><a href="{{ url('sms-templates') }}">SMS Templates</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="{{ url('otp-settings') }}">OTP</a></li>
                                                    <li><a href="{{ url('gdpr-settings') }}">GDPR Cookies</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu">
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-settings-dollar fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">Financial Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('payment-gateway-settings') }}">Payment Gateway</a></li>
                                                    <li><a href="{{ url('bank-accounts') }}">Bank Accounts </a></li>
                                                    <li><a href="{{ url('tax-rates') }}">Tax Rates</a></li>
                                                    <li><a href="{{ url('currencies') }}">Currencies</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu">
                                                <a href="javascript:void(0);" class="active subdrop">
                                                    <i class="ti ti-settings-2 fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">Other Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('storage-settings') }}">Storage</a></li>
                                                    <li><a href="{{ url('banned-ips') }}" class="active">Ban IP Address </a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card flex-fill mb-0 w-50">
                        <div class="card-header d-flex align-items-center flex-wrap gap-2">
                            <h5 class="card-title flex-grow-1 mb-0">Ban IP Address</h5>
                            <div class="flex-shrink-0">
                                <button class="btn btn-primary add-btn" data-bs-toggle="modal" data-bs-target="#add-banip"><i class="ti ti-circle-plus me-1"></i>Add Ban IP Address</button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>IP Address</th>
                                            <th>Reason</th>
                                            <th>Created On</th>
                                            <th class="no-sort text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-gray-9 fw-medium">211.11.0.25</td>
                                            <td>
                                                <p>Suspicious Activity</p>
                                            </td>
                                            <td>25 Apr 2026</td>
                                            <td class="action-table-data justify-content-end">
                                                <div class="edit-delete-action">
                                                    <a class="me-2 p-2" href="{{ url('banned-ips/1/edit') }}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <a data-bs-toggle="modal" data-bs-target="#delete-modal" class="p-2" href="javascript:void(0);">
                                                        <i data-feather="trash-2" class="feather-trash-2"></i>
                                                    </a>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-gray-9 fw-medium">211.03.0.11</td>
                                            <td>
                                                <p>Spam or Abuse</p>
                                            </td>
                                            <td>18 Mar 2026</td>
                                            <td class="action-table-data justify-content-end">
                                                <div class="edit-delete-action">
                                                    <a class="me-2 p-2" href="{{ url('banned-ips/1/edit') }}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <a data-bs-toggle="modal" data-bs-target="#delete-modal" class="p-2" href="javascript:void(0);">
                                                        <i data-feather="trash-2" class="feather-trash-2"></i>
                                                    </a>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-gray-9 fw-medium">211.24.0.17</td>
                                            <td>
                                                <p>Unauthorized Access</p>
                                            </td>
                                            <td>06 Feb 2026</td>
                                            <td class="action-table-data justify-content-end">
                                                <div class="edit-delete-action">
                                                    <a class="me-2 p-2" href="{{ url('banned-ips/1/edit') }}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <a data-bs-toggle="modal" data-bs-target="#delete-modal" class="p-2" href="javascript:void(0);">
                                                        <i data-feather="trash-2" class="feather-trash-2"></i>
                                                    </a>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-gray-9 fw-medium">211.12.0.34</td>
                                            <td>
                                                <p>Violation of Terms</p>
                                            </td>
                                            <td>02 Jan 2026</td>
                                            <td class="action-table-data justify-content-end">
                                                <div class="edit-delete-action">
                                                    <a class="me-2 p-2" href="{{ url('banned-ips/1/edit') }}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <a data-bs-toggle="modal" data-bs-target="#delete-modal" class="p-2" href="javascript:void(0);">
                                                        <i data-feather="trash-2" class="feather-trash-2"></i>
                                                    </a>
                                                </div>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
        <p class="mb-0">2014 - 2026 &copy; DreamsPOS. All Right Reserved</p>
        <p>Designed &amp; Developed by <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
    </div>



    <!-- Add BanIp -->

    <!-- /Add BanIp -->

    <!-- Edit BanIp -->

    <!-- /Edit BanIp -->

    <!-- delete modal -->
    <div class="modal fade" id="delete-modal">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content p-5 px-3 text-center">
                    <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i class="ti ti-trash fs-24 text-danger"></i></span>
                    <h4 class="fs-20 fw-bold mb-2 mt-1">Delete Ban IP Address</h4>
                    <p class="mb-0 fs-16">Are you sure you want to delete ban IP address?</p>
                    <div class="modal-footer-btn mt-3 d-flex justify-content-center">
                        <button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</button>
                    </div>
            </div>
        </div>
    </div>
    </div>
    </div>
















    <!-- Sticky-sidebar -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/js/datatable.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

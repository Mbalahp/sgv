@extends('layouts.main')
@section('title', 'Email Settings (PHP Mailer <title>Email Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    <h1 class="visually-hidden">Email Settings: configure PHP Mailer and SMTP delivery, sender details and credentials for outgoing system emails.</h1>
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
                                                <a href="javascript:void(0);" class="active subdrop">
                                                    <i class="ti ti-device-desktop fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">System Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li class="submenu submenu-two"><a href="javascript:void(0);" class="active subdrop">Email<span class="menu-arrow inside-submenu"></span></a>
                                                        <ul>
                                                            <li><a href="{{ url('email-settings') }}" class="active">Email Settings</a></li>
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
                                                <a href="javascript:void(0);">
                                                    <i class="ti ti-settings-2 fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">Other Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('storage-settings') }}">Storage</a></li>
                                                    <li><a href="{{ url('banned-ips') }}">Ban IP Address </a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card flex-fill mb-0">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Email Settings</h4>
                            <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#test-mail">
                                Send test email
                            </a>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row">
                                <div class="col-xxl-4 col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="flex-column align-items-start">
                                                <div class="d-flex align-items-center justify-content-between w-100 mb-3">
                                                    <h5>PHP Mailer</h5>
                                                    <span class="badge bg-outline-success">Connected</span>
                                                </div>
                                                <p class="mb-3">Used to send emails safely and easily via PHP code from a web server.</p>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <a href="#" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#php-mail">
                                                        <i class="ti ti-tool me-2"></i>View Integration
                                                    </a>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user1" class="check" checked>
                                                    <label for="user1" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="flex-column align-items-start">
                                                <div class="d-flex align-items-center justify-content-between w-100 mb-3">
                                                    <h5>SMTP</h5>
                                                    <span class="badge bg-outline-success">Connected</span>
                                                </div>
                                                <p class="mb-3">SMTP is used to send, relay or forward messages from a mail client.</p>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <a href="#" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#smtp-mail">
                                                        <i class="ti ti-tool me-2"></i>View Integration
                                                    </a>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user2" class="check" checked>
                                                    <label for="user2" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="flex-column align-items-start">
                                                <div class="d-flex align-items-center justify-content-between w-100 mb-3">
                                                    <h5>SendGrid</h5>
                                                    <span class="badge bg-outline-success">Connected</span>
                                                </div>
                                                <p class="mb-3">Cloud-based email marketing tool that assists marketers and developers .</p>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <a href="#" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#send-grid">
                                                        <i class="ti ti-tool me-2"></i>Connect
                                                    </a>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user3" class="check" checked>
                                                    <label for="user3" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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



    <!-- Php Mail -->
    <div class="modal fade" id="php-mail">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <div class="page-title">
                <h4>PHP Mailer</h4>
            </div>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="{{ url('email-settings') }}">
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">From Email Address <span> *</span></label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Email Password <span> *</span></label>
                            <input type="password" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-0">
                            <label class="form-label"> From Email Name <span> *</span></label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    </div>
    </div>
    <!-- /Php Mail -->

    <!-- Smtp Mail -->
    <div class="modal fade" id="smtp-mail">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <div class="page-title">
                <h4>SMTP</h4>
            </div>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="{{ url('email-settings') }}">
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">From Email Address <span> *</span></label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Email Password <span> *</span></label>
                            <input type="password" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label"> Email Host <span> *</span></label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-0">
                            <label class="form-label"> Port <span> *</span></label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    </div>
    </div>
    <!-- /Smtp Mail -->

    <!-- Test Mail -->
    <div class="modal fade" id="test-mail">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <div class="page-title">
                <h4>Test Mail</h4>
            </div>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="{{ url('email-settings') }}">
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-0">
                            <label class="form-label">Enter Email Address <span> *</span></label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    </div>
    </div>
    <!-- /Test Mail -->

    <!-- Test Mail -->
    <div class="modal fade" id="send-grid">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <div class="page-title">
                <h4>SendGrid</h4>
            </div>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="{{ url('email-settings') }}">
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">From Email Address <span> *</span></label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Email Password <span> *</span></label>
                            <input type="password" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label"> Email Host <span> *</span></label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-0">
                            <label class="form-label"> Port <span> *</span></label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    </div>
    </div>
    <!-- /Test Mail -->















    <!-- Sticky-sidebar -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/js/datatable.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

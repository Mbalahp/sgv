@extends('layouts.main')
@section('title', 'System Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    <h1 class="visually-hidden">System Settings: manage general preferences, Google Captcha and Google Analytics configuration for the application.</h1>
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
                                                <a href="javascript:void(0);" class="active subdrop">
                                                    <i class="ti ti-world fs-18"></i>
                                                    <span class="fs-14 fw-medium ms-2">Website Settings</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <li><a href="{{ url('system-settings') }}" class="active">System Settings</a></li>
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
                                                    <li><a href="{{ url('sms-settings') }}">SMS Gateways</a></li>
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
                        <div class="card-header">
                            <h4 class="fs-18 fw-bold">System Settings</h4>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row">
                                <div class="col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="system-app-icon">
                                                        <img src="{{ asset('build/assets/img/icons/app-icon-07.svg') }}" alt="Img">
                                                    </span>
                                                    <div class="security-title">
                                                        <h5 class="fs-16 fw-medium">Google Captcha</h5>
                                                    </div>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user1" class="check" checked>
                                                    <label for="user1" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                            <p class="fs-14 mb-3">Captcha helps protect you from spam and password decryption</p>
                                            <div>
                                                <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#google-captcha"><i class="ti ti-tool me-1"></i>View Integration</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="system-app-icon">
                                                        <img src="{{ asset('build/assets/img/icons/app-icon-08.svg') }}" alt="Img">
                                                    </span>
                                                    <div class="security-title">
                                                        <h5 class="fs-16 fw-medium">Google Analytics</h5>
                                                    </div>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user2" class="check" checked>
                                                    <label for="user2" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                            <p class="fs-14 mb-3">Provides statistics and basic analytical tools for SEO and marketing purposes.</p>
                                            <div>
                                                <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#google-analytics"><i class="ti ti-tool me-1"></i>View Integration</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="system-app-icon">
                                                        <img src="{{ asset('build/assets/img/icons/app-icon-09.svg') }}" alt="Img">
                                                    </span>
                                                    <div class="security-title">
                                                        <h5 class="fs-16 fw-medium">Google Adsense Code</h5>
                                                    </div>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user3" class="check" checked>
                                                    <label for="user3" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                            <p class="fs-14 mb-3">Provides a way for publishers to earn money from their online content.</p>
                                            <div>
                                                <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#google-adsense"><i class="ti ti-tool me-1"></i>View Integration</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-12 col-md-6 d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="system-app-icon">
                                                        <img src="{{ asset('build/assets/img/icons/app-icon-10.svg') }}" alt="Img">
                                                    </span>
                                                    <div class="security-title">
                                                        <h5 class="fs-16 fw-medium">Google Map</h5>
                                                    </div>
                                                </div>
                                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                    <input type="checkbox" id="user4" class="check" checked>
                                                    <label for="user4" class="checktoggle">    </label>
                                                </div>
                                            </div>
                                            <p class="fs-14 mb-3">Provides detailed information about geographical regions and sites worldwide.</p>
                                            <div>
                                                <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#configure-google-map"><i class="ti ti-tool me-1"></i>View Integration</a>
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



    <!-- Google Captcha -->
    <div class="modal fade" id="google-captcha">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4 class="fs-18 fw-bold">Configure Google Captcha</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('system-settings') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Google Rechaptcha Site Key <span> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-0">
                                    <label class="form-label">Google Rechaptcha Secret Key <span> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- /Google Captcha -->

    <!-- Google Analytics -->
    <div class="modal fade" id="google-analytics">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4 class="fs-18 fw-bold">Configure Google Analytics</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('system-settings') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-0">
                                    <label class="form-label">Google Analytics <span> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- /Google Analytics -->

    <!-- Google Adsense -->
    <div class="modal fade" id="google-adsense">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4 class="fs-18 fw-bold">Configure Google Adsense Code</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('system-settings') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-0">
                                    <label class="form-label">Google Adsense Code <span> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- /Google Adsense -->

    <!-- Google Map -->
    <div class="modal fade" id="configure-google-map">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="page-wrapper-new p-0">
            <div class="content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4 class="fs-18 fw-bold">Configure Google Map ID</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ url('system-settings') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-0">
                                    <label class="form-label">Enter Map ID <span> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- /Google Map -->















    <!-- Sticky-sidebar -->
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/js/datatable.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

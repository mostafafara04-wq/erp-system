<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>ERP System - إدارة الموارد</title>
    <meta name="description" content="نظام ERP لإدارة الموارد بشكل متكامل مع أداء عالي وتجربة مستخدم سلسة." />

    <!-- Favicons -->
    <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />
    <link rel="manifest" href="{{ asset('assets/img/favicons/manifest.json') }}" />
    <meta name="theme-color" content="#ffffff" />

    <!-- Overlay Scrollbars CSS -->
    <link href="{{ asset('assets/vendor/overlayscrollbars/OverlayScrollbars.min.css') }}" rel="stylesheet" />

    <!-- DataTables & Select2 CSS (CDN سريع) -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/js/datatables.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/lib/select2/select2.min.css') }}">

    <!-- Theme Styles -->
    <link href="{{ asset('assets/css/theme-rtl.min.css') }}" rel="stylesheet" id="style-rtl" />
    <link href="{{ asset('assets/css/theme.min.css') }}" rel="stylesheet" id="style-default" />
    <link href="{{ asset('assets/css/user-rtl.min.css') }}" rel="stylesheet" id="user-style-rtl" />
    <link href="{{ asset('assets/css/user.min.css') }}" rel="stylesheet" id="user-style-default" />

    <!-- Vendor Scripts -->
    <script src="{{ asset('assets/vendor/js/jquery-3.7.1.min.js') }}"></script>

    {{-- Bootstrap --}}
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.min.js') }}" defer></script>

    {{-- DataTables --}}
    <script src="{{ asset('assets/vendor/js/datatables.min.js') }}" defer></script>

    {{-- Chart.js --}}
    <script src="{{ asset('assets/lib/chart.js/Chart.bundle.min.js') }}" defer></script>

    {{-- Select2 --}}
    <script src="{{ asset('assets/lib/select2/select2.min.js') }}" defer></script>

    {{-- JSZip (للتصدير في DataTables Buttons) --}}
    <script src="{{ asset('assets/lib/jszip/jszip.min.js') }}" defer></script>

    <!-- Config & Overlay Scrollbars JS -->
    <script src="{{ asset('assets/js/config.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/overlayscrollbars/OverlayScrollbars.min.js') }}" defer></script>

    <!-- RTL/LTR Switch -->
    <script defer>
        var isRTL = JSON.parse(localStorage.getItem("isRTL"));
        if (isRTL) {
            document.getElementById("style-default").setAttribute("disabled", true);
            document.getElementById("user-style-default").setAttribute("disabled", true);
            document.querySelector("html").setAttribute("dir", "rtl");
        } else {
            document.getElementById("style-rtl").setAttribute("disabled", true);
            document.getElementById("user-style-rtl").setAttribute("disabled", true);
        }
    </script>
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="flex-grow-1" id="top">
        <div class="container" data-layout="container">
            <script>
                var isFluid = JSON.parse(localStorage.getItem("isFluid"));
                if (isFluid) {
                    var container = document.querySelector("[data-layout]");
                    container.classList.remove("container");
                    container.classList.add("container-fluid");
                }
            </script>
            <nav class="navbar navbar-light navbar-vertical navbar-expand-xl">


                <script>
                    var navbarStyle = localStorage.getItem("navbarStyle");
                    if (navbarStyle) {
                        document
                            .querySelector(".navbar-vertical")
                            .classList.add(`navbar-${navbarStyle}`);
                    } else {
                        document
                            .querySelector(".navbar-vertical")
                            .classList.add("navbar-dark");
                    }
                </script>
                <div class="d-flex align-items-center">
                    <div class="toggle-icon-wrapper">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>



                    <a class="navbar-brand" href="{{-- {{ route('index') }} --}}">
                        <div class="d-flex align-items-center py-3">
                            <img class="me-2" src="{{ asset('assets/img/favicons/favicon.ico') }}" alt="Logo"
                                width="40" />
                            <span class="font-sans-serif fw-bolder fs-5 d-inline-block">
                                ERP
                            </span>
                        </div>
                    </a>
                    <div class="theme-control-toggle fa-icon-wait px-2">
                        <input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle"
                            type="checkbox" data-theme-control="theme" value="dark" checked="true">
                        <label class="mb-0 theme-control-toggle-label theme-control-toggle-light"
                            for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title=""
                            data-bs-original-title="Switch to light theme" aria-label="Switch to light theme"><svg
                                class="svg-inline--fa fa-sun fa-w-16 fs-0" aria-hidden="true" focusable="false"
                                data-prefix="fas" data-icon="sun" role="img" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M256 160c-52.9 0-96 43.1-96 96s43.1 96 96 96 96-43.1 96-96-43.1-96-96-96zm246.4 80.5l-94.7-47.3 33.5-100.4c4.5-13.6-8.4-26.5-21.9-21.9l-100.4 33.5-47.4-94.8c-6.4-12.8-24.6-12.8-31 0l-47.3 94.7L92.7 70.8c-13.6-4.5-26.5 8.4-21.9 21.9l33.5 100.4-94.7 47.4c-12.8 6.4-12.8 24.6 0 31l94.7 47.3-33.5 100.5c-4.5 13.6 8.4 26.5 21.9 21.9l100.4-33.5 47.3 94.7c6.4 12.8 24.6 12.8 31 0l47.3-94.7 100.4 33.5c13.6 4.5 26.5-8.4 21.9-21.9l-33.5-100.4 94.7-47.3c13-6.5 13-24.7.2-31.1zm-155.9 106c-49.9 49.9-131.1 49.9-181 0-49.9-49.9-49.9-131.1 0-181 49.9-49.9 131.1-49.9 181 0 49.9 49.9 49.9 131.1 0 181z">
                                </path>
                            </svg>
                        </label>
                        <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark"
                            for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title=""
                            data-bs-original-title="Switch to dark theme" aria-label="Switch to dark theme"><svg
                                class="svg-inline--fa fa-moon fa-w-16 fs-0" aria-hidden="true" focusable="false"
                                data-prefix="fas" data-icon="moon" role="img" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M283.211 512c78.962 0 151.079-35.925 198.857-94.792 7.068-8.708-.639-21.43-11.562-19.35-124.203 23.654-238.262-71.576-238.262-196.954 0-72.222 38.662-138.635 101.498-174.394 9.686-5.512 7.25-20.197-3.756-22.23A258.156 258.156 0 0 0 283.211 0c-141.309 0-256 114.511-256 256 0 141.309 114.511 256 256 256z">
                                </path>
                            </svg>
                        </label>
                    </div>
                </div>

                <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
                    <div class="navbar-vertical-content scrollbar">
                        <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                            <li class="nav-item">
                                <a class="nav-link" href="/index" role="button"
                                    @if (request()->is('index')) active @endif aria-expanded="false">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-calendar-alt"></span></span>
                                        <span class="nav-link-text ps-1">الرئيسيه</span>
                                    </div>
                                </a>
                            </li>

                            <li class="nav-item">
                                <!-- label-->
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">الصفحات
                                    </div>
                                    <div class="col ps-0">
                                        <hr class="mb-0 navbar-vertical-divider" />
                                    </div>
                                </div>
                            </li>


                            <a class="nav-link dropdown-indicator
                                @if (Route::is('courses.*') || Route::is('sections.*') || request()->is('account*') || Route::is('resources.*')) active @endif"
                                href="#orders" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="orders">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-warehouse"></span></span>
                                    <span class="nav-link-text ps-1">المخازن والفروع</span>
                                </div>
                            </a>

                            <ul class="nav collapse  @if (request()->is('warehouses*') ||
                                    request()->is('branches*') ||
                                    request()->is('departments*') ||
                                    request()->is('account*') ||
                                    request()->is('products*')) show @endif" id="orders">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('warehouses')) active @endif"
                                        href="{{ route('warehouses.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">المخازن</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('account')) active @endif"
                                        href="{{ route('stock.balance') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">رصيد المخازن</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('branches')) active @endif"
                                        href="{{ route('branches.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">الفروع</span>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('departments')) active @endif"
                                        href="{{ route('departments.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">الاقسام</span>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('products')) active @endif"
                                        href="{{ route('products.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">المنتجات</span>
                                        </div>
                                    </a>
                                </li>

                            </ul>
                            <!-- parent pages -->
                            <a class="nav-link dropdown-indicator @if (request()->is('suppliers') || request()->is('customers')) active @endif"
                                href="#subs" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="subs">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-users"></span></span>
                                    <span class="nav-link-text ps-1">الموردين والعملاء</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('suppliers') ||
                                    request()->is('customers') ||
                                    request()->is('purchases') ||
                                    request()->is('sales_invoices') ||
                                    request()->is('packages')) show @endif" id="subs">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('suppliers')) active @endif"
                                        href="{{ route('suppliers.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">الموردين</span>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('customers') || request()->is('customers/create')) active @endif"
                                        href="{{ route('customers.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">العملاء</span>
                                        </div>
                                    </a>
                                </li>

                            </ul>
                            <a class="nav-link dropdown-indicator @if (request()->is('purchases*') || request()->is('sales_invoices*')) active @endif"
                                href="#accounts" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="accounts">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span
                                            class="fas fa-file-invoice-dollar"></span></span>
                                    <span class="nav-link-text ps-1">الفواتير</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('purchases*') || request()->is('sales-invoices*')) show @endif" id="accounts">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('purchases')) active @endif"
                                        href="{{ route('purchases.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">فواتير الشراء</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('sales-invoices')) active @endif"
                                        href="{{ route('sales-invoices.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">فواتير البيع</span>
                                        </div>
                                    </a>
                                </li>

                            </ul>
                            <!-- parent pages -->
                            <a class="nav-link dropdown-indicator @if (request()->is('orders*') || request()->is('Users') || request()->is('roles')) active @endif"
                                href="#users" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="users">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-box"></span></span>
                                    <span class="nav-link-text ps-1">الطلبيات</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('orders*') || request()->is('Users') || request()->is('roles')) show @endif" id="users">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('orders')) active @endif"
                                        href="{{ route('orders.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">الطلبيات</span>
                                        </div>
                                    </a>
                                </li>




                            </ul>

                            <a class="nav-link dropdown-indicator @if (request()->is('work-schedules*') ||
                                    request()->is('employees*') ||
                                    request()->is('attendances*') ||
                                    request()->is('reward-penalty*') ||
                                    request()->is('employee_loans*')) active @endif"
                                href="#attend" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="attend">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-user-tie"></span></span>
                                    <span class="nav-link-text ps-1">الموظفين</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('work-schedules*') ||
                                    request()->is('employees*') ||
                                    request()->is('attendances*') ||
                                    request()->is('employee_loans*') ||
                                    request()->is('reward-penalty*') ||
                                    request()->is('payrolls*')) show @endif" id="attend">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('work-schedules*')) active @endif"
                                        href="{{ route('work-schedules.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">جداول العمل</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('employees*')) active @endif"
                                        href="{{ route('employees.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">الموظفين</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('attendances*')) active @endif"
                                        href="{{ route('attendances.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">تسجيل حضور وانصراف</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('payrolls*')) active @endif"
                                        href="{{ route('payrolls.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">المرتبات</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('employee_loans*')) active @endif"
                                        href="{{ route('employee_loans.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">السٌلف</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('reward-penalty*')) active @endif"
                                        href="{{ route('reward-penalty.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">المكافئات والجزاءات</span>
                                        </div>
                                    </a>
                                </li>

                            </ul>
                            <a class="nav-link dropdown-indicator @if (request()->is('expenses*') || request()->is('treasury_transactions') || request()->is('balance')) active @endif"
                                href="#treasury" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="treasury">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-money-bill-wave"></span></span>
                                    <span class="nav-link-text ps-1">الخزينة</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('expenses*') ||
                                    request()->is('expense-categories') ||
                                    request()->is('treasury-transactions*') ||
                                    request()->is('balance')) show @endif" id="treasury">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('expenses') || request()->is('expense-categories')) active @endif"
                                        href="{{ route('expenses.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">المصاريف</span>
                                        </div>
                                    </a>
                                </li>



                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('treasury-transactions*')) active @endif"
                                        href="{{ route('treasury_transactions.index') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">حركات الخزينه</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('balance')) active @endif"
                                        href="{{ route('treasury_transactions.balance') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">رصيد الخزينه</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                            <a class="nav-link dropdown-indicator @if (request()->is('orders*') || request()->is('reports*') || request()->is('roles')) active @endif"
                                href="#reports" role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="reports">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-chart-bar"></span></span>
                                    <span class="nav-link-text ps-1">التقارير</span>
                                </div>
                            </a>

                            <ul class="nav collapse @if (request()->is('orders*') || request()->is('reports*') || request()->is('roles')) show @endif" id="reports">
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->is('reports*')) active @endif"
                                        href="{{ route('reports') }}" aria-expanded="false">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">التقارير</span>
                                        </div>
                                    </a>
                                </li>




                            </ul>
                            <li class="nav-item mt-4">
                                @auth
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-falcon-danger w-100">
                                            <span class="fas fa-sign-out-alt"></span>
                                            <span class="ms-1">تسجيل خروج</span>
                                        </button>
                                    </form>
                                @endauth

                                @guest
                                    <a href="{{ route('login') }}" class="btn btn-falcon-success w-100">
                                        <span class="fas fa-sign-in-alt"></span>
                                        <span class="ms-1">تسجيل دخول</span>
                                    </a>
                                @endguest
                            </li>


                        </ul>
                    </div>
                </div>
            </nav>


        </div>


    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->



    @if (session('success'))
        <div id="toast-success"
            style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;
            background-color: #d1e7dd; border-left: 6px solid #198754;
            padding: 18px 22px; border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            display: flex; align-items: center; min-width: 320px;">
            <span class="fas fa-check-circle text-success me-3" style="font-size: 28px;"></span>
            <span style="flex: 1; font-size: 18px; font-weight: 600; color: #0f5132;">
                {{ session('success') }}
            </span>
            <button type="button" onclick="document.getElementById('toast-success').remove()"
                style="background: none; border: none; font-size: 22px; color: #0f5132;
                   margin-left: 12px; cursor: pointer;">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-success');
                if (toast) toast.remove();
            }, 5000);
        </script>
    @endif

    {{-- Danger Toast --}}
    @if (session('danger'))
        <div id="toast-danger"
            style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;
            background-color: #f8d7da; border-left: 6px solid #dc3545;
            padding: 18px 22px; border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            display: flex; align-items: center; min-width: 320px;">
            <span class="fas fa-times-circle text-danger me-3" style="font-size: 28px;"></span>
            <span style="flex: 1; font-size: 18px; font-weight: 600; color: #842029;">
                {{ session('danger') }}
            </span>
            <button type="button" onclick="document.getElementById('toast-danger').remove()"
                style="background: none; border: none; font-size: 22px; color: #842029;
                   margin-left: 12px; cursor: pointer;">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-danger');
                if (toast) toast.remove();
            }, 5000);
        </script>
    @endif

    {{-- Info Toast --}}
    @if (session('info'))
        <div id="toast-info"
            style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;
            background-color: #cff4fc; border-left: 6px solid #0dcaf0;
            padding: 18px 22px; border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            display: flex; align-items: center; min-width: 320px;">
            <span class="fas fa-info-circle text-info me-3" style="font-size: 28px;"></span>
            <span style="flex: 1; font-size: 18px; font-weight: 600; color: #055160;">
                {{ session('info') }}
            </span>
            <button type="button" onclick="document.getElementById('toast-info').remove()"
                style="background: none; border: none; font-size: 22px; color: #055160;
                   margin-left: 12px; cursor: pointer;">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-info');
                if (toast) toast.remove();
            }, 5000);
        </script>
    @endif




    <div class="content me-xl-250 px-3 px-md-4">
        <main class="main" id="top">
            <div class="container" data-layout="container">
                @yield('content')
            </div>
        </main>
    </div>


    <style>
        .content {
            margin-inline-start: 0;
        }

        @media (min-width: 1200px) {
            .content {
                margin-inline-start: 250px;
            }
        }
    </style>




    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            <div class="row justify-content-between align-items-center fs--1 mt-4 mb-3">
                <div class="col-md-auto text-center text-md-start mb-2 mb-md-0">
                    <p class="mb-0 text-600">
                        Thank you for creating with Faragalla WebSite
                        <span class="d-none d-md-inline"> | </span>
                        <br class="d-md-none" />
                        <span>{{ date('Y') }}</span>
                        <a href="https://infinitysystm.com">InfinityGroup</a>
                    </p>
                </div>
                <div class="col-md-auto text-center text-md-end">
                    <p class="mb-0 text-600">v3.4.0</p>
                </div>
            </div>
        </div>
    </footer>
    <style>
        .select2-container {
            width: 100% !important;
        }

        /* Light mode */

        html:not(.dark) .select2-container--default .select2-selection--single {

            background-color: #fff;
            border: 1px solid #ced4da;
            height: 38px;
            padding: 6px 12px;
            border-radius: 0.375rem;
            color: #212529;
            display: flex;
            align-items: center;

        }

        html:not(.dark) .select2-container--default .select2-selection--single .select2-selection__rendered {

            color: #212529;

        }

        html:not(.dark) .select2-dropdown {

            background-color: #fff;
            border: 1px solid #ced4da;

        }

        html:not(.dark) .select2-results__option {

            color: #212529;

        }

        html:not(.dark) .select2-results__option--highlighted {

            background-color: #e9ecef !important;

        }

        html:not(.dark) .select2-container--default .select2-selection--single .select2-selection__placeholder {

            color: #6c757d;

        }



        /* ========== Dark mode (Falcon) ========== */

        html.dark .select2-container--default .select2-selection--single {

            background-color: #0b1727;
            border: 1px solid rgba(255, 255, 255, .15);
            color: #d8e2ef;
            height: 38px;
            border-radius: 0.375rem;
        }

        html.dark .select2-container--default .select2-selection--single .select2-selection__rendered {

            color: #d8e2ef;

        }

        html.dark .select2-dropdown {

            background-color: #0b1727;
            border: 1px solid rgba(255, 255, 255, .15);

        }

        html.dark .select2-results__option {

            color: #d8e2ef;

        }

        html.dark .select2-results__option--highlighted {

            background-color: #132238 !important;

        }

        html.dark .select2-container--default .select2-selection--single .select2-selection__placeholder {

            color: #9da9bb;

        }
    </style>



    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="{{ asset('assets/vendor/anchorjs/anchor.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/is/is.min.js') }}" defer></script>

    <!-- Vite compiled app.js -->
    @vite('resources/js/app.js')

    <script src="{{ asset('assets/js/purchases.js') }}" defer></script>

    @stack('scripts')

</body>

</html>

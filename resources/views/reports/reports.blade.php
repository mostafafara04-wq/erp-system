@extends('layouts.panel')

@section('content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📊 التقارير</h4>
            </div>
            <div class="card-body">

                <!-- اختيار نوع التقرير -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="reportType" class="form-label">اختر نوع التقرير</label>
                        <select id="reportType" class="form-control">
                            <option value="">-- اختر --</option>
                            <option value="warehouseStock">📦 رصيد المخازن</option>
                            <option value="branches">🏢 الفروع ومنتجاتها</option>
                            <option value="suppliers">📦 الموردين</option>
                            <option value="customers">👥 العملاء</option>
                            <option value="invoices">🧾 فواتير البيع والشراء</option>
                            <option value="orders">📑 الطلبيات</option>
                            <option value="employees">👨‍💼 الموظفين</option>
                            <option value="treasury">💰 الخزنة</option>
                        </select>
                    </div>
                </div>

                <!-- هنا هنحط التقارير -->
                <div id="reportContainer">
                    <!-- تقرير رصيد المخازن -->
                    <div id="warehouseStockReport" class="report-section d-none">
                        <h5>📦 تقرير رصيد المخازن</h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="warehouseSelect" class="form-label">اختر المخزن</label>
                                <select id="warehouseSelect" data-url="{{ route('warehouses.select2') }}"
                                    class="form-control"></select>
                            </div>
                            <div class="col-md-3">
                                <label for="dateFrom" class="form-label">من</label>
                                <input type="date" id="dateFrom" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label for="dateTo" class="form-label">إلى</label>
                                <input type="date" id="dateTo" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    <table id="stockTable" data-url="{{ route('reports.warehouseStock') }}"
                                        class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>الكود</th>
                                                <th>اسم المنتج</th>
                                                <th>الكمية</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>

                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <canvas id="stockChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- تقرير الموردين -->
                    <div id="suppliersReport" class="report-section d-none">
                        <h5>📦 تقرير الموردين</h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="supplierSelect" class="form-label">اختر المورد</label>
                                <select id="supplierSelect" data-url="{{ route('reports.suppliers') }}"
                                    class="form-control"></select>
                            </div>
                            <div class="col-md-3">
                                <label for="dateFromSup" class="form-label">من</label>
                                <input type="date" id="dateFromSup" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label for="dateToSup" class="form-label">إلى</label>
                                <input type="date" id="dateToSup" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    <table id="suppliersTable" data-url="{{ route('reports.suppliers') }}"
                                        class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>رقم التليفون</th>
                                                <th>اسم المورد</th>
                                                <th>إجمالي الفواتير</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>

                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <canvas id="suppliersChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div id="customersReport" class="report-section d-none">
                        <h5>👥 تقرير العملاء</h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="customerSelect" class="form-label">اختر العميل</label>
                                <select id="customerSelect" class="form-control">
                                    <option></option> <!-- فاضي عشان يبدأ بلا اختيار -->
                                    <option value="all">كل العملاء</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="dateFromCust" class="form-label">من</label>
                                <input type="date" id="dateFromCust" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label for="dateToCust" class="form-label">إلى</label>
                                <input type="date" id="dateToCust" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-8">
                                <table id="customersTable" data-url="{{ route('api.customers.search') }}"
                                    class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>اسم العميل</th>
                                            <th>رقم الهاتف</th>
                                            <th>إجمالي المشتريات</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="col-md-4">
                                <canvas id="customersChart"></canvas>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        window.routes = {
            warehouses: "{{ route('warehouses.select2') }}",
            warehouseStock: "{{ route('reports.warehouseStock') }}",
            suppliersSelect: "{{ route('reports.suppliers') }}",
            suppliersReport: "{{ route('reports.suppliers') }}",
            customers: "{{ route('api.customers.search') }}",
            customersReport: "{{ route('reports.customers') }}"

        };
    </script>
    <script src="{{ asset('assets/js/reports.js') }}" defer></script>
@endpush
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

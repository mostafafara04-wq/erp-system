@extends('layouts.panel')


@section('content')
    <div class="container py-5">
        <div class="row g-4">
            <!-- فواتير البيع -->
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted">فواتير البيع</h6>
                            <h3 class="fw-bold">{{ $salesInvoicesCount }}</h3>
                        </div>
                        <div class="icon bg-success text-white rounded-circle p-3">
                            <i class="fas fa-file-invoice-dollar fa-lg"></i>
                        </div>
                    </div>
                    <a href="{{ route('sales-invoices.index') }}" class="card-footer text-center text-success fw-bold">
                        عرض التفاصيل <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- فواتير الشراء -->
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted">فواتير الشراء</h6>
                            <h3 class="fw-bold">{{ $purchaseInvoicesCount }}</h3>
                        </div>
                        <div class="icon bg-primary text-white rounded-circle p-3">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                    </div>
                    <a href="{{-- {{ route('purchase_invoices.index') }} --}}" class="card-footer text-center text-primary fw-bold">
                        عرض التفاصيل <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- الطلبيات -->
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted">الطلبيات</h6>
                            <h3 class="fw-bold">{{ $ordersCount }}</h3>
                        </div>
                        <div class="icon bg-info text-white rounded-circle p-3">
                            <i class="fas fa-box fa-lg"></i>
                        </div>
                    </div>
                    <a href="{{ route('orders.index') }}" class="card-footer text-center text-info fw-bold">
                        عرض التفاصيل <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- العملاء -->
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted">العملاء</h6>
                            <h3 class="fw-bold">{{ $customersCount }}</h3>
                        </div>
                        <div class="icon bg-warning text-white rounded-circle p-3">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <a href="{{ route('customers.index') }}" class="card-footer text-center text-warning fw-bold">
                        عرض التفاصيل <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <style>
        .icon {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .icon.bg-success {
            background: linear-gradient(135deg, #28a745, #218838);
        }

        .icon.bg-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }

        .icon.bg-info {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
        }

        .icon.bg-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }

        .icon:hover {
            transform: scale(1.1);
            transition: 0.3s ease;
        }
    </style>
@endsection

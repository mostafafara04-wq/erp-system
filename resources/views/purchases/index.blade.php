@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">فواتير المشتريات</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('purchases.create') }}" class="btn btn-falcon-success btn-sm px-3">
                <span class="fas fa-plus"></span> إضافة فاتورة جديدة
            </a>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table class="table table-striped align-middle datatable w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم الفاتورة</th>
                            <th>المورد</th>
                            <th>تاريخ الفاتورة</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchases as $purchase)
                            <tr>
                                <td>{{ $purchase->id }}</td>
                                <td>{{ $purchase->invoice_number }}</td>
                                <td>{{ $purchase->supplier->name }}</td>
                                <td>{{ $purchase->purchase_date }}</td>
                                <td>{{ number_format($purchase->total_amount, 2) }}</td>
                                <td>
                                    @if ($purchase->status === 'pending')
                                        <span class="badge rounded-pill badge-soft-warning fs--1">
                                            <span class="fas fa-hourglass-half me-1"></span> معلقة
                                        </span>
                                    @elseif ($purchase->status === 'rejected')
                                        <span class="badge rounded-pill badge-soft-danger fs--1">
                                            <span class="fas fa-times-circle me-1"></span> مرفوضة
                                        </span>
                                    @else
                                        <span class="badge rounded-pill badge-soft-success fs--1">
                                            <span class="fas fa-check-circle me-1"></span> مكتملة
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('purchases.show', $purchase) }}"
                                        class="btn btn-sm btn-falcon-primary">
                                        عرض
                                    </a>
                                    <a href="{{ route('purchases.print', $purchase) }}" class="btn btn-sm btn-falcon-info">
                                        <span class="fas fa-file-pdf"></span> طباعه
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

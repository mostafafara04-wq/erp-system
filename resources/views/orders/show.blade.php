@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h3 class="mb-4">تفاصيل الطلبية رقم {{ $order->id }}</h3>

        <!-- بطاقة تفاصيل الطلبية -->
        <div class="card shadow-lg p-4 mb-4">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>الفرع:</strong> {{ $order->branch->name ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>الحالة:</strong> {{ $order->status }}</p>
                </div>
            </div>
        </div>

        <!-- جدول الأصناف المطلوبة -->
        <div class="card shadow-lg p-4 mb-4">
            <h5 class="mb-3">الأصناف المطلوبة</h5>
            <table class="table table-bordered table-hover align-middle">
                <thead >
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية المطلوبة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity_requested }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- الفواتير المرتبطة -->
        <div class="card shadow-lg p-4">
            <h5 class="mb-3">الفواتير المرتبطة بالطلبية</h5>
            @if ($order->salesInvoices->isEmpty())
                <p class="text-muted">لا توجد فواتير مرتبطة بهذه الطلبية.</p>
            @else
                @foreach ($order->salesInvoices as $invoice)
                    <div class="card mb-3 border">
                        <div class="card-header bg-light">
                            <strong>فاتورة #{{ $invoice->id }}</strong> - بتاريخ {{ $invoice->invoice_date }}
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-striped align-middle">
                                <thead >
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الكمية</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->items as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection

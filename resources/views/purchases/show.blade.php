@extends('layouts.panel')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="container py-5">
        <h4 class="mb-3">تفاصيل فاتورة رقم {{ $purchase->invoice_number }}</h4>

        <div class="card shadow-lg p-4 mb-4">
            <p><strong>المورد:</strong> {{ $purchase->supplier->name }}</p>
            <p><strong>تاريخ الفاتورة:</strong> {{ $purchase->purchase_date }}</p>
            <p><strong>الإجمالي:</strong> {{ number_format($purchase->total_amount, 2) }}</p>
            <p><strong>الحالة:</strong>
                @if ($purchase->status === 'pending')
                    <span class="badge rounded-pill badge-soft-warning fs--1">
                        <span class="fas fa-hourglass-half me-1"></span> معلقة
                    </span>
                @else
                    <span class="badge rounded-pill badge-soft-success fs--1">
                        <span class="fas fa-check-circle me-1"></span> مكتملة
                    </span>
                @endif

            </p>
        </div>

        @if ($purchase->status === 'pending')
            <div class="card shadow-lg p-4 mb-4">
                <h5 class="mb-3">إضافة منتج للفاتورة</h5>
                <form action="{{ route('purchases.items.add', $purchase) }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">المنتج</label>
                            <select id="productSelect" name="product_id" class="form-select" required></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">المخزن</label>
                            <select id="warehouseSelect" name="warehouse_id" class="form-select" required></select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">الكمية</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">سعر شراء الوحده</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-falcon-success">إضافة</button>
                </form>
            </div>
        @endif

        <!-- جدول تفاصيل الفاتورة -->
        <div class="card shadow-lg p-4">
            <h5 class="mb-3">تفاصيل المنتجات</h5>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المنتج</th>
                            <th>المخزن</th>
                            <th>الكمية</th>
                            <th>سعر الشراء للوحده</th>
                            <th>الإجمالي</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchase->items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->warehouse->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
                                <td class="text-end">
                                    @if ($purchase->status === 'pending')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                            class="form-control d-inline w-25 item-input"
                                            data-url="{{ route('purchases.items.update', [$purchase, $item]) }}">

                                        <input type="number" step="0.01" name="price" value="{{ $item->price }}"
                                            class="form-control d-inline w-25 item-input"
                                            data-url="{{ route('purchases.items.update', [$purchase, $item]) }}">

                                        <form action="{{ route('purchases.items.delete', [$purchase, $item]) }}"
                                            method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-falcon-danger">حذف</button>
                                        </form>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($purchase->status === 'pending')
            <form action="{{ route('purchases.close', $purchase) }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-falcon-primary">تقفيل الفاتورة</button>
            </form>
        @endif
    </div>

@endsection

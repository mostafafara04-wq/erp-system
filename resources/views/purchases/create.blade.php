@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إضافة فاتورة شراء جديدة</h4>

        <div class="card shadow-lg p-4">
            <form action="{{ route('purchases.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">المورد</label>
                    <select id="supplierSelect" name="supplier_id" class="form-select" required></select>
                </div>

                <div class="mb-3">
                    <label class="form-label">تاريخ الفاتورة</label>
                    <input type="date" name="purchase_date" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-falcon-primary">حفظ الفاتورة</button>
                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>

@endsection

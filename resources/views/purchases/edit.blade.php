@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">تعديل فاتورة شراء</h4>

        <div class="card shadow-lg p-4">
            <form action="{{ route('purchases.update', $purchase) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label">المورد</label>
                    <select id="supplierSelect" name="supplier_id" class="form-select" required>
                        <option value="{{ $purchase->supplier->id }}" selected>{{ $purchase->supplier->name }}</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم الفاتورة</label>
                    <input type="text" name="invoice_number" class="form-control" value="{{ $purchase->invoice_number }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">تاريخ الفاتورة</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ $purchase->purchase_date }}"
                        required>
                </div>

                <button type="submit" class="btn btn-falcon-primary">حفظ التعديلات</button>
                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <h4 class="mb-3">تعديل المورد</h4>

    <div class="card shadow-lg p-4">
        <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">الاسم</label>
                <input type="text" name="name" class="form-control" value="{{ $supplier->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">الهاتف</label>
                <input type="text" name="phone" class="form-control" value="{{ $supplier->phone }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">الإيميل</label>
                <input type="email" name="email" class="form-control" value="{{ $supplier->email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">العنوان</label>
                <input type="text" name="address" class="form-control" value="{{ $supplier->address }}" required>
            </div>
            <button type="submit" class="btn btn-falcon-primary">حفظ التعديلات</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
@endsection

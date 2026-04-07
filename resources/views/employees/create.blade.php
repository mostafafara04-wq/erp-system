@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">إضافة موظف جديد</h2>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الإيميل</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">الراتب الأساسي</label>
            <input type="number" step="0.01" name="salary" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">جدول العمل</label>
            <select name="work_schedule_id" class="form-select">
                <option value="">اختر جدول العمل</option>
                @foreach($schedules as $schedule)
                    <option value="{{ $schedule->id }}">{{ $schedule->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-falcon-primary">حفظ</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

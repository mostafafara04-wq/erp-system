@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">إضافة جدول عمل جديد</h2>

        <form action="{{ route('work-schedules.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">اسم الجدول</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">بداية الدوام</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">نهاية الدوام</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">عدد الساعات الرسمية</label>
                <input type="number" name="work_hours" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">عدد أيام العمل الشهرية</label>
                <input type="number" name="work_days_per_month" class="form-control"
                    value="{{ old('work_days_per_month', $workSchedule->work_days_per_month ?? '') }}" required>
                <small class="text-muted">
                    ⚠️ برجاء تعديل هذا الرقم كل شهر حسب عدد أيام العمل الفعلية للشهر الحالي.
                </small>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">سعر الساعة الإضافية</label>
                    <input type="number" step="0.01" name="overtime_rate" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">خصم التأخير (لكل ساعة)</label>
                    <input type="number" step="0.01" name="late_penalty_rate" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-falcon-primary">حفظ</button>
            <a href="{{ route('work-schedules.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection

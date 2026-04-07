@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">تعديل جدول العمل</h2>

        <form action="{{ route('work-schedules.update', $workSchedule->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">اسم الجدول</label>
                <input type="text" name="name" class="form-control" value="{{ $workSchedule->name }}" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">بداية الدوام</label>
                    <input type="time" name="start_time" class="form-control" value="{{ $workSchedule->start_time }}"
                        required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">نهاية الدوام</label>
                    <input type="time" name="end_time" class="form-control" value="{{ $workSchedule->end_time }}"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">عدد الساعات الرسمية</label>
                <input type="number" name="work_hours" class="form-control" value="{{ $workSchedule->work_hours }}"
                    required>
            </div>

            <!-- ✅ الحقل الجديد -->
            <div class="mb-3">
                <label class="form-label">عدد أيام العمل الشهرية</label>
                <input type="number" name="work_days_per_month" class="form-control"
                    value="{{ $workSchedule->work_days_per_month }}" required>
            </div>



            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">سعر الساعة الإضافية</label>
                    <input type="number" step="0.01" name="overtime_rate" class="form-control"
                        value="{{ $workSchedule->overtime_rate }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">خصم التأخير (لكل ساعة)</label>
                    <input type="number" step="0.01" name="late_penalty_rate" class="form-control"
                        value="{{ $workSchedule->late_penalty_rate }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-falcon-primary">تحديث</button>
            <a href="{{ route('work-schedules.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection

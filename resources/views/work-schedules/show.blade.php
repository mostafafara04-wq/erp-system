@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">تفاصيل جدول العمل</h2>

    <div class="card shadow-sm p-4">
        <p><strong>الاسم:</strong> {{ $workSchedule->name }}</p>
        <p><strong>بداية الدوام:</strong> {{ $workSchedule->start_time }}</p>
        <p><strong>نهاية الدوام:</strong> {{ $workSchedule->end_time }}</p>
        <p><strong>عدد ايام العمل:</strong> {{ $workSchedule->work_days_per_month }}</p>
        <p><strong>عدد الساعات الرسمية:</strong> {{ $workSchedule->work_hours }}</p>
        <p><strong>سعر الساعة الإضافية:</strong> {{ $workSchedule->overtime_rate }} جنيه</p>
        <p><strong>خصم التأخير:</strong> {{ $workSchedule->late_penalty_rate }} جنيه</p>
    </div>

    <div class="mt-3">
        <a href="{{ route('work-schedules.edit', $workSchedule->id) }}" class="btn btn-primary">تعديل</a>
        <a href="{{ route('work-schedules.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>
@endsection

@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">تعديل بيانات الموظف</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الإيميل</label>
            <input type="email" name="email" class="form-control" value="{{ $employee->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">الهاتف</label>
            <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}">
        </div>

        <div class="mb-3">
            <label class="form-label">الراتب الأساسي</label>
            <input type="number" step="0.01" name="salary" class="form-control" value="{{ $employee->salary }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">جدول العمل</label>
            <select name="work_schedule_id" class="form-select">
                <option value="">اختر جدول العمل</option>
                @foreach($schedules as $schedule)
                    <option value="{{ $schedule->id }}" {{ $employee->work_schedule_id == $schedule->id ? 'selected' : '' }}>
                        {{ $schedule->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-falcon-primary">تحديث</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

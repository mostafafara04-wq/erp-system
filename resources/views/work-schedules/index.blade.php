@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h2 class="fw-bold mb-3">جداول العمل</h2>
            <a href="{{ route('work-schedules.create') }}" class="btn btn-falcon-success mb-3">
                <i class="fas fa-plus"></i> إضافة جدول جديد
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table  table-hover align-middle text-center">
                    <thead >
                        <tr>
                            <th>الاسم</th>
                            <th>بداية الدوام</th>
                            <th>نهاية الدوام</th>
                            <th>عدد الساعات</th>
                            <th>أيام العمل الشهرية</th>
                            <th>سعر الساعة الإضافية</th>
                            <th>خصم التأخير</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->name }}</td>
                                <td>{{ $schedule->start_time }}</td>
                                <td>{{ $schedule->end_time }}</td>
                                <td>{{ $schedule->work_hours }}</td>

                                <td>
                                    {{ $schedule->work_days_per_month }}
                                    <br>
                                    <small class="text-muted">
                                        ⚠️ عدل الرقم حسب الشهر الحالي
                                    </small>
                                </td>

                                <td>{{ $schedule->overtime_rate }} جنيه</td>
                                <td>{{ $schedule->late_penalty_rate }} جنيه</td>
                                <td>
                                    <a href="{{ route('work-schedules.edit', $schedule->id) }}"
                                        class="btn btn-sm btn-falcon-primary mb-1">
                                        تعديل
                                    </a>
                                    <form action="{{ route('work-schedules.destroy', $schedule->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-falcon-danger"
                                            onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">لا توجد جداول عمل مسجلة بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

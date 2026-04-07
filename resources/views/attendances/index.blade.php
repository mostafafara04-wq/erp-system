@extends('layouts.panel')

@section('content')
    <div class="container py-5">

        <!-- العنوان + الأزرار -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="fw-bold">سجلات الحضور والانصراف</h2>
            <div class="btn-group" role="group" aria-label="أزرار تسجيل الحضور والانصراف">
                <a href="{{ route('attendances.create') }}" class="btn btn-falcon-success">
                    <i class="fas fa-plus"></i> تسجيل حضور
                </a>
                <a href="{{ route('attendances.checkout.form') }}" class="btn btn-falcon-warning">
                    <i class="fas fa-sign-out-alt"></i> تسجيل انصراف
                </a>
            </div>
        </div>

        <!-- الجدول -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle datatable">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>التاريخ</th>
                            <th>وقت الدخول</th>
                            <th>وقت الخروج</th>
                            <th>ساعات العمل</th>
                            <th>الساعات الإضافية</th>
                            <th>التأخير (دقائق)</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td scope="row">{{ $attendance->employee->name }}</td>
                                <td>{{ $attendance->date }}</td>
                                <td>{{ $attendance->check_in }}</td>
                                <td>{{ $attendance->check_out ?? '—' }}</td>
                                <td>{{ abs($attendance->worked_hours) }}</td>
                                <td>{{ $attendance->overtime_hours }}</td>
                                <td>{{ $attendance->late_minutes }}</td>
                                <td>
                                    <a href="{{ route('attendances.edit', $attendance->id) }}"
                                        class="btn btn-sm btn-falcon-primary" aria-label="تعديل سجل الحضور">
                                        تعديل
                                    </a>
                                    <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-falcon-danger"
                                            onclick="return confirm('هل أنت متأكد من الحذف؟')" aria-label="حذف سجل الحضور">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty

                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

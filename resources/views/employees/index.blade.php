@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">الموظفين</h2>
        <a href="{{ route('employees.create') }}" class="btn btn-falcon-success">
            <i class="fas fa-plus"></i> إضافة موظف جديد
        </a>
    </div>


    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle datatable ">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الإيميل</th>
                        <th>الهاتف</th>
                        <th>الراتب</th>
                        <th>جدول العمل</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email ?? '-' }}</td>
                            <td>{{ $employee->phone ?? '-' }}</td>
                            <td>{{ $employee->salary }} جنيه</td>
                            <td>{{ $employee->workSchedule->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-falcon-primary">
                                    تعديل
                                </a>
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-falcon-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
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

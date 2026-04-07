@extends('layouts.panel')

@section('content')
    <div class="container">
        <h2 class="mb-4">إدارة السلف</h2>

        <a href="{{ route('employee_loans.create') }}" class="btn btn-falcon-success mb-3">إضافة سلفة جديدة</a>

        <div class="table-responsive">
            <table id="loansTable" class="table table-striped table-bordered align-middle text-center  datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الموظف</th>
                        <th>المبلغ</th>
                        <th>الشهر</th>
                        <th>الحالة</th>
                        <th>المبلغ المسدد</th>
                        <th>خطة الخصم</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>
                            <td>{{ $loan->employee->name }}</td>
                            <td>{{ number_format($loan->amount, 2) }} جنيه</td>
                            <td>{{ $loan->month }}</td>
                            <td>
                                @if ($loan->status === 'pending')
                                    <span class="text-warning fw-bold">مستحقة</span>
                                @elseif($loan->status === 'partial')
                                    <span class="text-info fw-bold">مسددة جزئيًا</span>
                                @else
                                    <span class="text-success fw-bold">مسددة بالكامل</span>
                                @endif
                            </td>
                            <td>{{ number_format($loan->paid_back_amount, 2) }} جنيه</td>
                            <td>{{ $loan->deduction_plan === 'one_time' ? 'دفعة واحدة' : 'أقساط' }}</td>
                            <td>
                                <a href="{{ route('employee_loans.edit', $loan->id) }}"
                                    class="btn btn-sm btn-falcon-info">تعديل</a>
                                <form action="{{ route('employee_loans.destroy', $loan->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-falcon-danger"
                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection


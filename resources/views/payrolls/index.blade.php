@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h2 class="fw-bold mb-3">تقرير المرتبات الشهرية</h2>
            <div class="btn-group mb-3" role="group">
                <a href="{{ route('payrolls.generate') }}" class="btn btn-falcon-success">
                    <i class="fas fa-sync-alt"></i> إنشاء تقرير جديد
                </a>
            </div>
        </div>

        <!-- فلترة -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('payrolls.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="month" class="form-label">الشهر</label>
                        <input type="month" name="month" id="month" class="form-control"
                            value="{{ request('month') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="employee" class="form-label">الموظف</label>
                        <select name="employee_id" id="employee" class="form-select"></select>
                    </div>

                    <div class="col-md-3 align-self-end">
                        <button type="submit" class="btn btn-falcon-primary w-100">
                            <i class="fas fa-filter"></i> فلترة
                        </button>
                    </div>

                    <div class="col-md-3 align-self-end">
                        <button type="submit" class="btn btn-falcon-warning w-100" name="action" value="export">
                            <i class="fas fa-file-excel"></i> تصدير إلى Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- جدول المرتبات -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table id="payrollTable" class="table table-hover align-middle text-center datatable" style="width:100%">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>الشهر</th>
                            <th>أيام العمل</th>
                            <th>أيام الغياب</th>
                            <th>ساعات العمل</th>
                            <th>الساعات الإضافية</th>
                            <th>التأخير (دقائق)</th>
                            <th>الراتب الأساسي</th>
                            <th>إضافة أوفر تايم</th>
                            <th>المكافآت</th>
                            <th>الجزاءات</th>
                            <th>خصم السلف</th>
                            <th>خصم التأخير</th>
                            <th>خصم الغياب</th>
                            <th>الراتب النهائي</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $payroll)
                            <tr>
                                <td>{{ $payroll->employee->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($payroll->start_date)->format('F Y') }}</td>
                                <td>{{ $payroll->work_days }}</td>
                                <td>{{ $payroll->absent_days }}</td>
                                <td>{{ $payroll->worked_hours }}</td>
                                <td>{{ $payroll->overtime_hours }}</td>
                                <td>{{ $payroll->late_minutes }}</td>
                                <td class="text-secondary">{{ number_format($payroll->basic_salary, 2) }}</td>
                                <td class="text-success fw-bold">{{ number_format($payroll->overtime_amount, 2) }}</td>
                                <td class="text-success">
                                    @php
                                        $rewards = $payroll->employee
                                            ->rewards()
                                            ->whereBetween('date', [$payroll->start_date, $payroll->end_date])
                                            ->sum('amount');
                                    @endphp
                                    {{ number_format($rewards, 2) }}
                                </td>
                                <td class="text-danger">
                                    @php
                                        $penalties = $payroll->employee
                                            ->penalties()
                                            ->whereBetween('date', [$payroll->start_date, $payroll->end_date])
                                            ->sum('amount');
                                    @endphp
                                    ({{ number_format($penalties, 2) }})
                                </td>
                                <td class="text-warning fw-bold">({{ number_format($payroll->loan_deduction, 2) }})</td>
                                <td class="text-info fw-bold">({{ number_format($payroll->late_deduction, 2) }})</td>
                                <td class="text-primary fw-bold">({{ number_format($payroll->absence_deduction, 2) }})</td>
                                <td class="text-dark fw-bold">{{ number_format($payroll->net_salary, 2) }}</td>
                                <td>
                                    <a href="{{ route('payrolls.show', $payroll->id) }}"
                                        class="btn btn-falcon-info">عرض</a>
                                    @if ($payroll->status !== 'paid')
                                        <button type="button" class="btn btn-falcon-success" data-bs-toggle="modal"
                                            data-bs-target="#payModal{{ $payroll->id }}">
                                            قبض
                                        </button>
                                    @endif
                                </td>
                            </tr>

                            <!-- Modal -->
                            <div class="modal fade" id="payModal{{ $payroll->id }}" tabindex="-1"
                                aria-labelledby="payModalLabel{{ $payroll->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="payModalLabel{{ $payroll->id }}">تأكيد قبض المرتب
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="إغلاق"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>الموظف:</strong> {{ $payroll->employee->name }}</p>
                                            <p><strong>التاريخ:</strong>
                                                {{ \Carbon\Carbon::parse($payroll->date)->format('d-m-Y') }}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('employee_salaries.earn', $payroll->id) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_id"
                                                    value="{{ $payroll->employee_id }}">
                                                <input type="hidden" name="payroll_id" value="{{ $payroll->id }}">
                                                <input type="hidden" name="amount" value="{{ $payroll->net_salary }}">
                                                <input type="hidden" name="month" value="{{ $payroll->month }}">
                                                <button type="button" class="btn btn-falcon-secondary"
                                                    data-bs-dismiss="modal">إلغاء</button>
                                                <button type="submit" class="btn btn-falcon-success">تأكيد القبض</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty

                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#employee').select2({
                placeholder: 'اختر الموظف',
                ajax: {
                    url: '{{ route('api.employees.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });
        });
    </script>
 
@endsection

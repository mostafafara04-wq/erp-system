@extends('layouts.panel')

@section('content')
    <div class="container">
        <h4 class="mb-3">تفاصيل مرتب الموظف: {{ $payroll->employee->name }}</h4>
        <p class="text-muted">الشهر: {{ \Carbon\Carbon::parse($payroll->start_date)->format('F Y') }}</p>

        <table class="table table-sm table-bordered text-center align-middle">
            <tbody>
                <tr>
                    <th>الأساسي</th>
                    <td>{{ number_format($payroll->basic_salary, 2) }} جنيه</td>
                </tr>
                <tr>
                    <th>أوفر تايم</th>
                    <td class="text-success">+{{ number_format($payroll->overtime_amount, 2) }}</td>
                </tr>
                <tr>
                    <th>مكافآت</th>
                    <td class="text-success">+{{ number_format($payroll->reward_amount, 2) }}</td>
                </tr>
                <tr>
                    <th>جزاءات</th>
                    <td class="text-danger">-{{ number_format($payroll->penalty_amount, 2) }}</td>
                </tr>
                <tr>
                    <th>تأخير</th>
                    <td class="text-danger">-{{ number_format($payroll->late_deduction, 2) }}</td>
                </tr>
                <tr>
                    <th>غياب</th>
                    <td class="text-danger">-{{ number_format($payroll->absence_deduction, 2) }}</td>
                </tr>
                <tr>
                    <th>سلف</th>
                    <td class="text-danger">-{{ number_format($payroll->loan_deduction, 2) }}</td>
                </tr>
                <tr class="table-primary">
                    <th>الصافي</th>
                    <td class="fw-bold">{{ number_format($payroll->net_salary, 2) }} جنيه</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('payrolls.index') }}" class="btn btn-sm btn-secondary">رجوع</a>
    </div>
@endsection

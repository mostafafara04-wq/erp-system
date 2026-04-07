@extends('layouts.panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- إجمالي الإيداعات -->
        <div class="col-md-4 mb-3">
            <div class="card border-success shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">إجمالي الإيداعات</h5>
                    <h3 class="text-success fw-bold">{{ number_format($totalDeposits, 2) }}</h3>
                </div>
            </div>
        </div>

        <!-- إجمالي السحوبات -->
        <div class="col-md-4 mb-3">
            <div class="card border-danger shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">إجمالي السحوبات</h5>
                    <h3 class="text-danger fw-bold">{{ number_format($totalWithdraws, 2) }}</h3>
                </div>
            </div>
        </div>

        <!-- الرصيد الحالي -->
        <div class="col-md-4 mb-3">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">💰 رصيد الخزنة الحالي</h5>
                    <h3 class="text-primary fw-bold">{{ number_format($balance, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>
{{--
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">تفاصيل الرصيد</h5>
        </div>
        <div class="card-body">
            <p><strong>رصيد الخزنة = إجمالي الإيداعات - إجمالي السحوبات</strong></p>
            <p>رصيدك الحالي محسوب بشكل مباشر من جدول الحركات (treasury_transactions).</p>
        </div>
    </div> --}}
</div>
@endsection

@extends('layouts.panel')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="mb-0"> تفاصيل الحركة</h3>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <strong> التاريخ:</strong>
                        <span>{{ \Carbon\Carbon::parse($transaction->date)->format('d-m-Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong> النوع:</strong>
                        @if ($transaction->type == 'deposit')
                            <span class="badge badge-soft-success">إيداع</span>
                        @else
                            <span class="badge badge-soft-danger">سحب</span>
                        @endif
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>المبلغ:</strong>
                        <span class=" fw-bold">{{ number_format($transaction->amount, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>العملية المرتبطة:</strong>
                        @if ($transaction->related)
                            <span class="text-info">
                                {{ class_basename($transaction->related_type) }} #{{ $transaction->related_id }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong> المستخدم:</strong>
                        <span>{{ $transaction->user->name ?? '-' }}</span>
                    </li>
                </ul>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('treasury_transactions.index') }}" class="btn btn-secondary">
                    ← رجوع
                </a>
            </div>
        </div>
    </div>
@endsection

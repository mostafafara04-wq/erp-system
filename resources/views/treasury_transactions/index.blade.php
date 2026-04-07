@extends('layouts.panel')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">حركات الخزنة</h3>

            </div>

            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle  datatable">
                    <thead>
                        <tr>
                            <th> التاريخ</th>
                            <th> النوع</th>
                            <th> المبلغ</th>
                            <th> العملية المرتبطة</th>
                            <th> المستخدم</th>
                            <th> عرض</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d-m-Y') }}</td>
                                <td>
                                    @if ($transaction->type == 'deposit')
                                        <span class="badge badge-soft-success">إيداع</span>
                                    @else
                                        <span class="badge badge-soft-danger">سحب</span>
                                    @endif
                                </td>
                                <td><strong>{{ number_format($transaction->amount, 2) }}</strong></td>
                                <td>
                                    @if ($transaction->related)
                                        <span class="text-primary">
                                            {{ class_basename($transaction->related_type) }} #{{ $transaction->related_id }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $transaction->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('treasury_transactions.show', $transaction->id) }}"
                                        class="btn btn-sm btn-falcon-info">
                                        تفاصيل
                                    </a>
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

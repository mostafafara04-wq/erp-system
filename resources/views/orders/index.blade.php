@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إدارة الطلبيات</h4>

        <div class="d-flex justify-content-between mb-3">
          
            <a href="{{ route('orders.create') }}" class="btn btn-falcon-success btn-sm px-3">
                <span class="fas fa-plus"></span> إضافة طلبية جديدة
            </a>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="ordersTable" class="table table-striped align-middle  datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الفرع</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->branch->name ?? '-' }}</td>
                                <td>{{ $order->status }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-falcon-info">
                                        عرض
                                    </a>

                                    @if ($order->status == 'pending')
                                        <a href="{{ route('orders.approve.page', $order->id) }}"
                                            class="btn btn-sm btn-falcon-success">
                                            تقفيل
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>
@endsection

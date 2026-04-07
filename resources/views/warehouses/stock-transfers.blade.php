@extends('layouts.panel')

@section('content')
    <div class="container">
        <h3 class="mb-4">سجل التحويلات بين المخازن والفروع</h3>

        <!-- فلتر المخزن -->
        <form method="GET" action="{{ route('stock_transfers.index') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4 col-12">
                    <select name="warehouse_id" class="form-select">
                        <option value="">-- اختر المخزن --</option>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-12">
                    <button type="submit" class="btn btn-falcon-primary w-100">تصفية</button>
                </div>
            </div>
        </form>

        <!-- جدول التحويلات -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>المخزن المصدر</th>
                        <th>الفرع المستلم</th>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>من قام بالسحب</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transfers as $transfer)
                        <tr>
                            <td>{{ $transfer->warehouse->name ?? '-' }}</td>
                            <td>{{ $transfer->branch->name ?? '-' }}</td>
                            <td>{{ $transfer->product->name ?? '-' }}</td>
                            <td>{{ $transfer->quantity }}</td>
                            <td>{{ $transfer->user->name ?? '-' }}</td>
                            <td>{{ $transfer->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">لا توجد تحويلات مسجلة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $transfers->links() }}
        </div>
    </div>
@endsection

    @extends('layouts.panel')

    @section('content')
        <div class="container py-5">
            <h4 class="mb-3">تفاصيل الفاتورة رقم {{ $salesInvoice->id }}</h4>

            <div class="card shadow-lg p-4">
                <p><strong>العميل:</strong> {{ $salesInvoice->customer->name }}</p>
                <p><strong>المستخدم:</strong> {{ $salesInvoice->user->name }}</p>
                <p><strong>تاريخ الفاتورة:</strong> {{ $salesInvoice->invoice_date }}</p>
                <p><strong>الإجمالي:</strong> {{ $salesInvoice->total }}</p>

                <h5 class="mt-4">المنتجات</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salesInvoice->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->price }}</td>
                                <td>{{ $item->subtotal }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endsection

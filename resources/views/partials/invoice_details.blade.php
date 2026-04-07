<div class="card shadow-lg p-3 mb-3">
    <h6>فاتورة #{{ $invoice->id }} - بتاريخ {{ $invoice->invoice_date }}</h6>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

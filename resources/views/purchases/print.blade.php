<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>فاتورة شراء رقم {{ $purchase->invoice_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            max-height: 80px;
        }

        .company-info {
            text-align: right;
            font-size: 12px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        <h2>فاتورة شراء</h2>
        <p>رقم الفاتورة: {{ $purchase->invoice_number }}</p>
    </div>

    <div class="company-info">
        <p><strong>اسم الشركة:</strong> شركتك للتجارة</p>
        <p><strong>العنوان:</strong> طنطا - الغربية - مصر</p>
        <p><strong>الهاتف:</strong> 01000000000</p>
    </div>

    <p><strong>المورد:</strong> {{ $purchase->supplier->name }}</p>
    <p><strong>تاريخ الفاتورة:</strong> {{ $purchase->purchase_date }}</p>
    <p><strong>الإجمالي:</strong> {{ number_format($purchase->total_amount, 2) }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>المنتج</th>
                <th>المخزن</th>
                <th>الكمية</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchase->items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->warehouse->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>تم إنشاء الفاتورة بواسطة النظام - {{ date('Y-m-d H:i') }}</p>
    </div>
</body>

</html>

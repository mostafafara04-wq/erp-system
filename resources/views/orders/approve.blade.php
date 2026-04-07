@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">تقفيل الطلبية رقم {{ $order->id }}</h4>

        <!-- تفاصيل الطلبية -->
        <div class="card shadow-lg p-4 mb-4">
            <h5>تفاصيل الطلبية</h5>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية المطلوبة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity_requested }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- جدول فواتير البيع المرتبطة -->
        <div class="card shadow-lg p-4 mb-4">
            <h5>فواتير البيع المرتبطة بالطلبية</h5>
            @if ($invoices->isEmpty())
                <p class="text-muted">لا توجد فواتير مرتبطة بهذه الطلبية بعد.</p>
            @else
                @foreach ($invoices as $invoice)
                    <h6 class="mt-3">فاتورة رقم {{ $invoice->id }}</h6>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>الكمية</th>
                                <th>السعر</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->price }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @endif
        </div>


        <!-- اختيار الفواتير -->
        <div class="card shadow-lg p-4 mb-4">
            <form action="{{ route('orders.approve', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">اختر فاتورة بيع من الفرع {{ $order->branch->name }}</label>
                    <select id="invoiceSelect" class="form-select"></select>
                </div>

                <!-- تفاصيل الفواتير المختارة -->
                <div id="invoiceDetails"></div>

                <!-- نخزن ids الفواتير المختارة -->
                <div id="selectedInvoices"></div>

                <button type="submit" class="btn btn-falcon-primary">تقفيل الطلبية</button>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#invoiceSelect').select2({
                placeholder: 'اختر فاتورة بيع',
                ajax: {
                    url: '/api/sales-invoices?branch_id={{ $order->branch_id }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data.map(function(invoice) {
                                return {
                                    id: invoice.id,
                                    text: invoice.text
                                };
                            })
                        };
                    },
                    cache: true
                }
            });

            // عند اختيار فاتورة جديدة
            $('#invoiceSelect').on('select2:select', function(e) {
                let invoiceId = e.params.data.id;

                // نضيف hidden input لكل فاتورة جديدة
                $('#selectedInvoices').append('<input type="hidden" name="invoice_ids[]" value="' +
                    invoiceId + '">');

                $.ajax({
                    url: '/sales-invoices/details/' + invoiceId,
                    method: 'GET',
                    success: function(data) {
                        $('#invoiceDetails').append(data.html);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('حصل خطأ في تحميل تفاصيل الفاتورة');
                    }
                });
            });
        });
    </script>

    <style>
        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.15);
            height: 38px;
            padding: 6px 12px;
            border-radius: 0.375rem;
            color: #d8e2ef;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #d8e2ef;
            line-height: 24px;
        }

        .select2-dropdown {
            background-color: #0b1727;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .select2-results__option {
            color: #d8e2ef;
        }

        .select2-results__option--highlighted {
            background-color: #132238 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #9da9bb;
        }
    </style>
@endsection

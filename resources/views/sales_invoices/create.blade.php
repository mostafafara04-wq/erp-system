@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إضافة فاتورة بيع جديدة</h4>

        <div class="card shadow-lg p-4">
            <form action="{{ route('sales-invoices.store') }}" method="POST">
                @csrf
                <div class="mb-3 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <label class="form-label">العميل</label>
                        <select id="customerSelect" name="customer_id" class="form-select"></select>
                    </div>
                    <div class="ms-2 mt-4">
                        <a href="{{ route('customers.create') }}" class="btn btn-falcon-success">
                            + إضافة عميل جديد
                        </a>
                    </div>
                </div>


                <div class="mb-3">
                    <label class="form-label">تاريخ الفاتورة</label>
                    <input type="date" name="invoice_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">الطلبية (اختياري)</label>
                    <select id="orderSelect" name="order_id" class="form-select"></select>
                </div>
                <div id="itemsContainer">
                    <div class="row mb-3 item-row">
                        <div class="col-md-4">
                            <label class="form-label">المنتج</label>
                            <select class="form-select productSelect" name="items[0][product_id]"></select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الكمية</label>
                            <input type="number" class="form-control quantityInput" name="items[0][quantity]"
                                min="1">
                            <small class="text-muted availableQuantity"></small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">السعر</label>
                            <input type="number" class="form-control priceInput" name="items[0][price]" step="0.01"
                                readonly>
                        </div>
                    </div>
                </div>

                <!-- زرار إضافة منتج في صف مستقل -->
                <div class="mb-3 text-start">
                    <button type="button" id="addItemBtn" class="btn btn-falcon-success">+ إضافة منتج آخر</button>
                </div>

                <!-- أزرار الحفظ والإلغاء -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-falcon-primary">حفظ</button>
                    <a href="{{ route('sales-invoices.index') }}" class="btn btn-secondary">إلغاء</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#customerSelect').select2({
                placeholder: "ابحث عن العميل بالاسم أو التليفون...",
                ajax: {
                    url: "{{ route('api.customers.search') }}",
                    type: 'GET',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        // هنا الـ API بيرجع Array جاهز فيه id و text
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                width: '100%'
            });

            // تهيئة اختيار الطلبية
            $('#orderSelect').select2({
                placeholder: "اختر طلبية مرتبطة (اختياري)...",
                ajax: {
                    url: "{{ route('api.orders.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                width: '100%'
            });

            // تهيئة المنتجات
            let itemIndex = 1;

            function initProductSelect($select) {
                $select.select2({
                    placeholder: "ابحث عن المنتج بالاسم أو الكود...",
                    ajax: {
                        url: "{{ route('products.search') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: $.map(data.results, function(item) {
                                    return {
                                        id: item.id,
                                        text: item.text,
                                        price: item.price,
                                        quantity: item.quantity
                                    };
                                })
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    width: '100%'
                });

                $select.on('select2:select', function(e) {
                    var product = e.params.data;
                    $(this).closest('.item-row').find('.priceInput').val(product.price);
                    $(this).closest('.item-row').find('.availableQuantity').text("المتاح: " + product
                        .quantity);
                });
            }

            // تهيئة أول منتج
            initProductSelect($('.productSelect').first());

            // زرار إضافة منتج
            $('#addItemBtn').click(function() {
                let newRow = `
            <div class="row mb-3 item-row">
                <div class="col-md-4">
                    <label class="form-label">المنتج</label>
                    <select class="form-select productSelect" name="items[${itemIndex}][product_id]"></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" class="form-control quantityInput" name="items[${itemIndex}][quantity]" min="1">
                    <small class="text-muted availableQuantity"></small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">السعر</label>
                    <input type="number" class="form-control priceInput" name="items[${itemIndex}][price]" step="0.01" readonly>
                </div>
            </div>
        `;
                $('#itemsContainer').append(newRow);

                // تهيئة Select2 للمنتج الجديد
                initProductSelect($('#itemsContainer').find('.productSelect').last());

                itemIndex++;
            });
        });
    </script>
@endsection

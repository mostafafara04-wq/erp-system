@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إنشاء طلبية جديدة</h4>

        <div class="card shadow-lg p-4 mb-4">
            <!-- اختيار الفرع مرة واحدة -->
            <div class="mb-3">
                <label class="form-label">الفرع</label>
                <select id="branchSelect" name="branch_id" class="form-select" required></select>
            </div>

            <!-- إضافة منتجات للطلبية -->
            <div id="orderItemsWrapper" style="display:none;">
                <h5 class="mb-3">إضافة منتج للطلبية</h5>
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label class="form-label">المنتج</label>
                        <select id="productSelect" class="form-select"></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الكمية</label>
                        <input type="number" id="quantity" class="form-control" min="1">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" id="addProductBtn" class="btn btn-falcon-success w-100">إضافة منتج</button>
                    </div>
                </div>

                <!-- جدول المنتجات المضافة -->
                <div class="card shadow-lg p-3">
                    <h6 class="mb-3">المنتجات المضافة</h6>
                    <table class="table table-striped align-middle" id="itemsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المنتج</th>
                                <th>الكمية</th>
                                <th class="text-end">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <form action="{{ route('orders.store') }}" method="POST" class="mt-3" id="finalForm">
                    @csrf
                    <input type="hidden" name="branch_id" id="finalBranchId">
                    <div id="productsInputs"></div>
                    <button type="submit" class="btn btn-falcon-primary">تأكيد الطلبية</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // فرع
            $('#branchSelect').select2({
                placeholder: 'اختر الفرع',
                ajax: {
                    url: '/api/branches',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data.map(function(branch) {
                                return {
                                    id: branch.id,
                                    text: branch.text
                                };
                            })
                        };
                    },
                    cache: true
                }
            });

            // لما يختار الفرع نعرض المنتجات
            $('#branchSelect').on('change', function() {
                let branchId = $(this).val();
                if (branchId) {
                    $('#orderItemsWrapper').show();
                    $('#finalBranchId').val(branchId);

                    $('#productSelect').val(null).trigger('change').select2({
                        placeholder: 'اختر المنتج',
                        ajax: {
                            url: '/api/products?branch_id=' + branchId,
                            dataType: 'json',
                            delay: 250,
                            processResults: function(data) {
                                return {
                                    results: data.map(function(product) {
                                        return {
                                            id: product.id,
                                            text: product.text
                                        };
                                    })
                                };
                            },
                            cache: true
                        }
                    });
                }
            });

            let counter = 1;

            // إضافة منتج
            $('#addProductBtn').on('click', function() {
                let productId = $('#productSelect').val();
                let productText = $('#productSelect option:selected').text();
                let quantity = $('#quantity').val();

                if (productId && quantity > 0) {
                    // أضف صف للجدول
                    $('#itemsTable tbody').append(`
                <tr>
                    <td>${counter++}</td>
                    <td>${productText}</td>
                    <td>${quantity}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-falcon-danger removeItemBtn">حذف</button>
                    </td>
                </tr>
            `);

                    // أضف input hidden للفورم النهائي
                    $('#productsInputs').append(`
                <input type="hidden" name="products[${productId}]" value="${quantity}">
            `);
                }
            });

            // حذف منتج
            $(document).on('click', '.removeItemBtn', function() {
                let rowIndex = $(this).closest('tr').index();
                $(this).closest('tr').remove();
                $('#productsInputs input').eq(rowIndex).remove();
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

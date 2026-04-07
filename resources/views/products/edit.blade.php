@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">تعديل المنتج</h4>

        <div class="card shadow-lg p-4">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الكود</label>
                    <input type="text" id="codeInput" name="code" class="form-control" value="{{ $product->code }}"
                        required>
                </div>

                <!-- مكان عرض الباركود -->
                <div class="mb-3 text-center">
                    <label class="form-label d-block">الباركود</label>
                    <svg id="barcode"></svg>
                </div>

                <div class="mb-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}"
                        min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="number" step="0.01" name="price" id="priceInput" class="form-control"
                        value="{{ $product->price }}">
                    <small id="profitText" class="d-block mt-1 text-success"></small>
                </div>



                <!-- Select2 للأقسام -->
                <div class="mb-3">
                    <label class="form-label">القسم</label>
                    <select id="departmentSelect" name="department_id" class="form-select select2" required>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                data-warehouse-name="{{ $department->warehouse ? $department->warehouse->name : '-' }}"
                                {{ $product->department_id == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- عرض المخزن التابع للقسم -->
                <div class="mb-3">
                    <label class="form-label">المخزن التابع للقسم</label>
                    <input type="text" id="warehouseName" class="form-control"
                        value="{{ $product->department && $product->department->warehouse ? $product->department->warehouse->name : '-' }}"
                        readonly>
                </div>

                <button type="submit" class="btn btn-falcon-primary">حفظ التعديلات</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>

    <!-- مكتبة JsBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <script>
        function generateBarcode(value) {
            if (value.trim() !== "") {
                JsBarcode("#barcode", value, {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2,
                    height: 50,
                    displayValue: true
                });
            } else {
                document.getElementById("barcode").innerHTML = "";
            }
        }

        // أول مرة عند تحميل الصفحة
        generateBarcode(document.getElementById("codeInput").value);

        // عند الكتابة في الكود
        document.getElementById("codeInput").addEventListener("input", function() {
            generateBarcode(this.value);
        });

        // Select2 للأقسام + عرض المخزن
        $(document).ready(function() {
            $('#departmentSelect').select2();

            $('#departmentSelect').on('change', function() {
                let warehouseName = $(this).find(':selected').data('warehouse-name');
                $('#warehouseName').val(warehouseName ? warehouseName : '-');
            });

            $('#departmentSelect').trigger('change');
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let priceInput = document.getElementById("priceInput");
            let profitText = document.getElementById("profitText");

            // آخر سعر شراء من جدول warehouse_products
            let lastPurchasePrice = @json(\App\Models\WarehouseProduct::where('product_id', $product->id)->orderByDesc('updated_at')->value('price') ?? 0);

            priceInput.addEventListener("input", function() {
                let sellingPrice = parseFloat(this.value);
                if (!isNaN(sellingPrice)) {
                    if (sellingPrice <= lastPurchasePrice) {
                        profitText.textContent = "⚠️ السعر لازم يكون أكبر من آخر سعر شراء (" +
                            lastPurchasePrice + ")";
                        profitText.classList.remove("text-success");
                        profitText.classList.add("text-danger");
                    } else {
                        let profit = sellingPrice - lastPurchasePrice;
                        profitText.textContent = "مكسبك في الوحدة: " + profit.toFixed(2) + " جنيه";
                        profitText.classList.remove("text-danger");
                        profitText.classList.add("text-success");
                    }
                } else {
                    profitText.textContent = "";
                }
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

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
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

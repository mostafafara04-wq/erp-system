@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إضافة منتج جديد</h4>

        <div class="card shadow-lg p-4">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">الكود</label>
                    <input type="text" id="codeInput" name="code" class="form-control"
                        value="{{ old('code', $product->code ?? '') }}">
                </div>
                <div class="mb-3 text-center">
                    <label class="form-label d-block">الباركود</label>
                    <svg id="barcode"></svg>
                </div>

                <!-- Select2 للأقسام -->
                <div class="mb-3">
                    <label class="form-label">القسم</label>
                    <select id="departmentSelect" name="department_id" class="form-select select2">
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                data-warehouse-name="{{ $department->warehouse ? $department->warehouse->name : '-' }}">
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>



                <!-- عرض المخزن التابع للقسم -->
                <div class="mb-3">
                    <label class="form-label">المخزن التابع للقسم</label>
                    <input type="text" id="warehouseName" class="form-control" readonly>
                </div>

                <button type="submit" class="btn btn-falcon-primary">حفظ</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>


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
    </script>
    <script>
        $(document).ready(function() {
            $('#departmentSelect').select2();

            $('#departmentSelect').on('change', function() {
                let warehouseName = $(this).find(':selected').data('warehouse-name');
                $('#warehouseName').val(warehouseName ? warehouseName : '-');
            });

            $('#departmentSelect').trigger('change');
        });
    </script>
@endsection

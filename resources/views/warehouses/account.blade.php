@extends('layouts.panel')

@section('content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📦 رصيد المخازن</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="warehouseSelect" class="form-label">اختر المخزن</label>
                    <select id="warehouseSelect" class="form-control" style="width: 300px;"></select>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-striped datatable">
                        <thead>
                            <tr>
                                <th>الكود</th>
                                <th>اسم المنتج</th>
                                <th>الكمية</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>
    </div>
  
    <script>
        // تهيئة Select2 للمخازن
        $('#warehouseSelect').select2({
            ajax: {
                url: '{{ route('warehouses.select2') }}',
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
            minimumInputLength: 0,
            placeholder: 'اختر المخزن',
        });

        // عند اختيار المخزن
        $('#warehouseSelect').on('change', function() {
            let warehouseId = $(this).val();

            $.ajax({
                url: '{{ route('warehouses.products', ':id') }}'.replace(':id', warehouseId),
                type: 'GET',
                success: function(products) {

                    // امسح الجدول القديم
                    $('.datatable').DataTable().clear();

                    if (products.length === 0) {
                        // لازم 3 أعمدة بالظبط
                        $('.datatable').DataTable().row.add([
                            '-', 'لا توجد منتجات مرتبطة بهذا المخزن', '-'
                        ]);
                    } else {
                        products.forEach(p => {
                            $('.datatable').DataTable().row.add([
                                p.code ?? '-', // الكود
                                p.name ?? '-', // الاسم
                                p.quantity ?? 0 // الكمية
                            ]);
                        });
                    }

                    // اعمل draw مرة واحدة بعد إضافة كل الصفوف
                    $('.datatable').DataTable().draw();
                }
            });
        });
    </script>
@endsection
